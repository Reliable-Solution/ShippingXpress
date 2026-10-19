<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use App\Models\CourierShippingDetail;
use App\Models\ProductMaster;
use App\Models\Warehouse;

use App\Models\ShopifyIntegration;
use App\Services\ShopifyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ShopifyController extends Controller
{
    protected $shopifyService;

    public function __construct(ShopifyService $shopifyService)
    {
        $this->shopifyService = $shopifyService;
    }

    /**
     * Start the OAuth flow
     */
    public function connect(Request $request)
    {
        $request->validate([
            'shop_url' => 'required|string',
        ]);

        $shop = $request->shop_url;
        $shop = str_replace(['https://', 'http://', '.myshopify.com'], '', $shop);
        
        $nonce = Str::random(16);
        $scopes = 'read_orders,write_orders,read_products,write_products,read_locations,read_customers,read_fulfillments,write_fulfillments,read_merchant_managed_fulfillment_orders,write_merchant_managed_fulfillment_orders,read_third_party_fulfillment_orders,write_third_party_fulfillment_orders';
        $redirectUri = route('shopify.callback');
        $authUrl = $this->shopifyService->getAuthUrl($shop, $redirectUri, $scopes, $nonce);

        // Store nonce in session for security
        session(['shopify_nonce' => $nonce, 'shopify_shop' => $shop]);

        return redirect()->away($authUrl);
    }

    /**
     * Handle the callback from Shopify
     */
    public function callback(Request $request)
    {
        $shop = $request->shop;
        $code = $request->code;
        $state = $request->state;

        // Verify nonce
        if ($state !== session('shopify_nonce')) {
            if (Auth::check()) {
                return redirect()->route('admin.integrations')->with('error', 'Invalid Shopify session.');
            }
            return redirect()->route('create', ['shop' => $shop])->with('error', 'Invalid Shopify session.');
        }

        Log::info("Shopify callback received", [
            'shop' => $shop,
            'code' => $code ? 'present' : 'null',
            'state' => $state,
            'auth_check' => Auth::check(),
            'auth_id' => Auth::id()
        ]);

        $tokenData = $this->shopifyService->getAccessToken($shop, $code);

        Log::info("Shopify Token Exchange Response", ['data' => $tokenData]);

        if ($tokenData && isset($tokenData['access_token'])) {
            $shopDomain = str_replace(['https://', 'http://'], '', $shop);
            if (!str_contains($shopDomain, '.')) {
                $shopDomain .= '.myshopify.com';
            }

            // Check if store already exists in DB
            $existingIntegration = ShopifyIntegration::where('shop_url', 'like', "%{$shopDomain}%")->first();
            $allMatchingIntegrations = ShopifyIntegration::where('shop_url', 'like', "%{$shopDomain}%")->get();

            Log::info("Shopify DB Check in Callback", [
                'searched_shopDomain' => $shopDomain,
                'raw_shop_param' => $shop,
                'found_count' => $allMatchingIntegrations->count(),
                'matching_records' => $allMatchingIntegrations->toArray(),
                'existingIntegration_is_null' => is_null($existingIntegration),
                'existing_user_id' => $existingIntegration->user_id ?? null,
                'is_active' => $existingIntegration->is_active ?? null,
                'auth_check' => Auth::check(),
                'auth_id' => Auth::id()
            ]);

            // Case 1: User is already logged into ShippingXpress (Current Portal Flow)
            if (Auth::check()) {
                $userId = Auth::id();

                // Remove any old connected store(s) for this user to ensure only 1 store is connected per user
                ShopifyIntegration::where('user_id', $userId)
                    ->where('shop_url', '!=', $shop)
                    ->delete();

                $integration = ShopifyIntegration::updateOrCreate(
                    ['user_id' => $userId, 'shop_url' => $shop],
                    [
                        'api_key' => config('services.shopify.api_key'),
                        'api_secret' => config('services.shopify.api_secret'),
                        'access_token' => $tokenData['access_token'],
                        'refresh_token' => $tokenData['refresh_token'] ?? null,
                        'expires_at' => isset($tokenData['expires_in']) ? now()->addSeconds($tokenData['expires_in']) : null,
                        'is_active' => true
                    ]
                );

                // Automatically register webhooks
                $this->shopifyService->registerWebhooks($integration);

                return redirect()->route('dashboard')->with('success', 'Shopify store connected successfully!');
            }

            // Store in session for unauthenticated flows (so login or register both link it)
            session([
                'pending_shopify_integration' => [
                    'shop_url' => $shop,
                    'access_token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'] ?? null,
                    'expires_in' => $tokenData['expires_in'] ?? null,
                ]
            ]);

            // Case 2: Store already exists in DB with an active user, but user is not logged in -> Redirect to Login
            if ($existingIntegration && !empty($existingIntegration->user_id)) {
                // Update access token if renewed
                $existingIntegration->update([
                    'access_token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'] ?? $existingIntegration->refresh_token,
                    'expires_at' => isset($tokenData['expires_in']) ? now()->addSeconds($tokenData['expires_in']) : null,
                    'is_active' => true,
                ]);

                return redirect()->route('login', ['shop' => $shop])->with('info', 'Please log in to your ShippingXpress account.');
            }

            // Case 3: New Merchant / Store does NOT exist in DB -> Redirect to Register
            Log::info("Shopify redirecting to register (create)", ['shop' => $shop]);

            return redirect()->route('create', ['shop' => $shop]);
        }

        if (Auth::check()) {
            return redirect()->route('admin.integrations')->with('error', 'Failed to connect Shopify store.');
        }
        return redirect()->route('create', ['shop' => $shop])->with('error', 'Failed to connect Shopify store.');
    }

    /**
     * Sync orders from Shopify
     */
    public function syncOrders(Request $request)
    {
        $shop = $request->query('shop');
        if ($shop) {
            $shopDomain = str_replace(['https://', 'http://'], '', $shop);
            if (!str_contains($shopDomain, '.')) {
                $shopDomain .= '.myshopify.com';
            }
            $integration = ShopifyIntegration::where('shop_url', 'like', "%{$shopDomain}%")
                ->where('is_active', true)
                ->first();
        } else {
            $integration = ShopifyIntegration::where('user_id', Auth::id())
                ->where('is_active', true)
                ->first();
        }

        if (!$integration) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Please connect your Shopify store first.'], 400);
            }
            return redirect()->back()->with('error', 'Please connect your Shopify store first.');
        }

        try {
            $shopifyOrders = $this->shopifyService->getOrdersGraphQL($integration);
            
            $syncedCount = 0;

            // Extract all Shopify IDs from the returned orders
            $shopifyIds = collect($shopifyOrders)->map(function ($order) {
                return (string) Str::afterLast($order['id'], '/');
            })->toArray();

            // Fetch already synced order IDs in a single query
            $existingShopifyIds = Courier::where('vendor_id', $integration->user_id)
                ->whereIn('shopify_id', $shopifyIds)
                ->pluck('shopify_id')
                ->map(fn($id) => (string) $id)
                ->toArray();

            $baseTime = time();
            foreach ($shopifyOrders as $index => $order) {
                // Extract numeric ID from GID (gid://shopify/Order/123456789)
                $shopifyId = (string) Str::afterLast($order['id'], '/');

                // Check if already synced using the local array
                if (in_array($shopifyId, $existingShopifyIds)) {
                    continue;
                }

                DB::transaction(function () use ($order, $integration, $shopifyId, &$syncedCount, $baseTime, $index) {
                    // 1. Create Courier Order
                    // Mapping financial status to payment method
                    // PENDING / PARTIALLY_PAID -> COD, PAID -> Prepaid
                    $status = strtoupper($order['displayFinancialStatus'] ?? '');
                    $totalAmount = (float) ($order['totalPriceSet']['shopMoney']['amount'] ?? 0);
                    $totalOutstanding = isset($order['totalOutstandingSet']['shopMoney']['amount']) ? (float)$order['totalOutstandingSet']['shopMoney']['amount'] : null;

                    if ($status === 'PARTIALLY_PAID' || ($totalOutstanding !== null && $totalOutstanding > 0 && $status !== 'PAID')) {
                        $isCod = true;
                        $codAmt = $totalOutstanding > 0 ? $totalOutstanding : $totalAmount;
                    } elseif ($status === 'PENDING') {
                        $isCod = true;
                        $codAmt = $totalAmount;
                    } else {
                        $isCod = false;
                        $codAmt = 0;
                    }

                    // Calculate total order weight in grams from line items or totalWeight
                    $totalWeightGrams = 0;
                    if (isset($order['lineItems']['edges'])) {
                        foreach ($order['lineItems']['edges'] as $itemEdge) {
                            $item = $itemEdge['node'];
                            $qty = (int) ($item['quantity'] ?? 1);
                            $wValue = (float) ($item['weight']['value'] ?? 0);
                            $wUnit = strtoupper($item['weight']['unit'] ?? 'KILOGRAMS');

                            if ($wValue > 0) {
                                switch ($wUnit) {
                                    case 'KILOGRAMS':
                                    case 'KG':
                                        $itemGrams = $wValue * 1000;
                                        break;
                                    case 'GRAMS':
                                    case 'G':
                                        $itemGrams = $wValue;
                                        break;
                                    case 'POUNDS':
                                    case 'LB':
                                    case 'LBS':
                                        $itemGrams = $wValue * 453.59237;
                                        break;
                                    case 'OUNCES':
                                    case 'OZ':
                                        $itemGrams = $wValue * 28.3495;
                                        break;
                                    default:
                                        $itemGrams = $wValue * 1000; // default assume kg
                                        break;
                                }
                                $totalWeightGrams += ($itemGrams * $qty);
                            }
                        }
                    }

                    // Fallback to top-level totalWeight (Shopify returns totalWeight in grams) if line items weight is 0
                    if ($totalWeightGrams == 0 && isset($order['totalWeight']) && (float)$order['totalWeight'] > 0) {
                        $totalWeightGrams = (float)$order['totalWeight'];
                    }

                    $totalTax = (float) ($order['totalTaxSet']['shopMoney']['amount'] ?? 0);
                    $shippingCharges = (float) ($order['totalShippingPriceSet']['shopMoney']['amount'] ?? 0);

                    // Check if 100% shipping discount application is present
                    $has100PercentShippingDiscount = false;
                    if (isset($order['discountApplications']['edges']) && is_array($order['discountApplications']['edges'])) {
                        foreach ($order['discountApplications']['edges'] as $discEdge) {
                            $node = $discEdge['node'] ?? [];
                            $targetType = strtoupper($node['targetType'] ?? '');
                            $pct = isset($node['value']['percentage']) ? (float)$node['value']['percentage'] : null;
                            if ($targetType === 'SHIPPING_LINE' && $pct !== null && $pct == 100.0) {
                                $has100PercentShippingDiscount = true;
                                break;
                            }
                        }
                    }

                    if ($has100PercentShippingDiscount) {
                        $shippingCharges = 0;
                    }

                    // Calculate courier level custom discount (from discountAllocations with 'title')
                    // and Amt_off (from discountAllocations with 'code' and allocationMethod 'ACROSS')
                    $totalCourierDiscount = 0;
                    $totalAmtOff = 0;
                    if (isset($order['lineItems']['edges'])) {
                        foreach ($order['lineItems']['edges'] as $itemEdge) {
                            $item = $itemEdge['node'];
                            if (isset($item['discountAllocations']) && is_array($item['discountAllocations'])) {
                                foreach ($item['discountAllocations'] as $allocation) {
                                    $app = $allocation['discountApplication'] ?? [];
                                    $allocMethod = strtoupper($app['allocationMethod'] ?? '');
                                    $amount = (float) ($allocation['allocatedAmountSet']['shopMoney']['amount'] ?? 0);

                                    if (!empty($app['title'])) {
                                        $totalCourierDiscount += $amount;
                                    } elseif (!empty($app['code']) && $allocMethod === 'ACROSS') {
                                        $totalAmtOff += $amount;
                                    }
                                }
                            }
                        }
                    }

                    $taxesIncluded = isset($order['taxesIncluded']) ? (bool) $order['taxesIncluded'] : false;
                    $taxIncludedVal = $taxesIncluded ? 1 : 0;

                    Log::info("Shopify Order Sync Processing", [
                        'shopify_id' => $shopifyId,
                        'order_name' => $order['name'] ?? null,
                        'total_amount' => $totalAmount,
                        'total_tax' => $totalTax,
                        'taxes_included' => $taxesIncluded,
                        'shipping_charges' => $shippingCharges,
                        'courier_discount' => $totalCourierDiscount,
                        'amt_off' => $totalAmtOff,
                        'total_weight_grams' => $totalWeightGrams,
                        'is_cod' => $isCod,
                    ]);

                    $warehouseId = $this->resolveWarehouseId($integration->user_id);

                    $courier = Courier::create([
                        'vendor_id' => $integration->user_id,
                        'warehouse_id' => $warehouseId,
                        'order_id' => $baseTime + $index,
                        'shopify_id' => $shopifyId,
                        'spid' => $order['name'] ?? null,
                        'payment_method' => $isCod ? 'COD' : 'Prepaid',
                        'courier_category' => 'B2C',
                        'courier_type' => 'Forward',
                        'transport_mode' => 'Surface',
                        'weight' => round($totalWeightGrams, 2),
                        'length' => 0,
                        'breadth' => 0,
                        'height' => 0,
                        'vol_weight' => round($totalWeightGrams / 1000, 3),
                        'shipping_charges' => 0,
                        'shopify_shipping_charges' => $shippingCharges,
                        'tax_amount' => $totalTax,
                        'TaxIncluded' => $taxIncludedVal,
                        'discount' => $totalCourierDiscount,
                        'Amt_off' => $totalAmtOff,
                        'cod_amt' => $codAmt,
                        'seller_name' => null,
                        'status' => 0,
                        'courier_status' => 0,
                        'channels' => 'Shopify',
                    ]);

                    // 2. Create Billing/Shipping Detail
                    $shipAddress = $order['shippingAddress'] ?? $order['billingAddress'] ?? [];
                    $billAddress = $order['billingAddress'] ?? $order['shippingAddress'] ?? [];
                    
                    if (!empty($shipAddress) || !empty($billAddress)) {
                        $altRawPhone = $order['customer']['phone'] ?? '9316809586';
                        $altPhone = $this->cleanPhoneNumber($altRawPhone);

                        // Save Shipping Detail
                        if (!empty($shipAddress)) {
                            $shipFName = $shipAddress['firstName'] ?? '';
                            $shipLName = $shipAddress['lastName'] ?? '';
                            $shipRawPhone = $shipAddress['phone'] ?? ($order['customer']['phone'] ?? ($order['phone'] ?? '0000000000'));
                            $shipPhone = $this->cleanPhoneNumber($shipRawPhone);

                            CourierShippingDetail::create([
                                'courier_id' => $courier->id,
                                'first_name' => $shipFName,
                                'last_name' => $shipLName,
                                'phone' => $shipPhone,
                                'Alternative_phoneno' => $altPhone,
                                'address_1' => $shipAddress['address1'] ?? '',
                                'address_2' => $shipAddress['address2'] ?? '',
                                'city' => $shipAddress['city'] ?? '',
                                'state' => $shipAddress['province'] ?? '',
                                'pin_code' => $shipAddress['zip'] ?? '',
                            ]);
                        }

                        // Save Billing Detail (uses billing address, falls back to shipping address if billing was empty)
                        if (!empty($billAddress)) {
                            $billFName = $billAddress['firstName'] ?? '';
                            $billLName = $billAddress['lastName'] ?? '';
                            $billRawPhone = $billAddress['phone'] ?? ($order['customer']['phone'] ?? ($order['phone'] ?? '0000000000'));
                            $billPhone = $this->cleanPhoneNumber($billRawPhone);

                            $sameAsShipping = ($shipAddress == $billAddress) ? 'YES' : 'NO';

                            CourierBillingDetail::create([
                                'courier_id' => $courier->id,
                                'first_name' => $billFName,
                                'last_name' => $billLName,
                                'phone' => $billPhone,
                                'Alternative_phoneNo' => $altPhone,
                                'address_1' => $billAddress['address1'] ?? '',
                                'address_2' => $billAddress['address2'] ?? '',
                                'city' => $billAddress['city'] ?? '',
                                'state' => $billAddress['province'] ?? '',
                                'pin_code' => $billAddress['zip'] ?? '',
                                'same_as_shipping' => $sameAsShipping,
                            ]);
                        }
                    }

                    // 3. Create Products
                    if (isset($order['lineItems']['edges'])) {
                        foreach ($order['lineItems']['edges'] as $itemEdge) {
                            $item = $itemEdge['node'];

                            // Calculate line item product_discount (from discountAllocations with 'code' and NOT 'ACROSS')
                            $productDiscount = 0;
                            if (isset($item['discountAllocations']) && is_array($item['discountAllocations'])) {
                                foreach ($item['discountAllocations'] as $allocation) {
                                    $app = $allocation['discountApplication'] ?? [];
                                    $allocMethod = strtoupper($app['allocationMethod'] ?? '');
                                    if (!empty($app['code']) && $allocMethod !== 'ACROSS') {
                                        $productDiscount += (float) ($allocation['allocatedAmountSet']['shopMoney']['amount'] ?? 0);
                                    }
                                }
                            }

                            CourierProduct::create([
                                'courier_id' => $courier->id,
                                'name' => $item['title'],
                                'qty' => $item['quantity'],
                                'amount' => $item['originalUnitPriceSet']['shopMoney']['amount'] ?? 0,
                                'discount_amount' => $productDiscount,
                                'sku' => $item['sku'] ?? '',
                            ]);

                            $sku = $item['sku'] ?? '';
                            // $imageUrl = $item['image']['url'] 
                            //     ?? $item['variant']['image']['url'] 
                            //     ?? $item['variant']['product']['featuredImage']['url'] 
                            //     ?? null;

                            $imageUrl = $item['variant']['product']['featuredImage']['url']
                                ?? $item['variant']['image']['url'] 
                                ?? $item['image']['url'] 
                                ?? null;


                            $wVal = (float) ($item['weight']['value'] ?? 0);
                            $wUnit = strtoupper($item['weight']['unit'] ?? 'KILOGRAMS');
                            switch ($wUnit) {
                                case 'GRAMS':
                                case 'G':
                                    $itemWeightInKg = $wVal / 1000;
                                    break;
                                case 'POUNDS':
                                case 'LB':
                                case 'LBS':
                                    $itemWeightInKg = $wVal * 0.45359237;
                                    break;
                                case 'OUNCES':
                                case 'OZ':
                                    $itemWeightInKg = $wVal * 0.0283495;
                                    break;
                                default:
                                    $itemWeightInKg = $wVal;
                                    break;
                            }



                            // Create product in catalog only if this SKU does not already exist for this user
                            $existingProduct = !empty($sku)
                                ? ProductMaster::where('user_id', $integration->user_id)->where('product_sku', $sku)->first()
                                : null;

                            if (!$existingProduct) {
                                ProductMaster::create([
                                    'user_id' => $integration->user_id,
                                    'product_sku' => $sku,
                                    'product_name' => $item['title'],
                                    'product_price' => $item['originalUnitPriceSet']['shopMoney']['amount'] ?? 0,
                                    'product_discount' => $productDiscount,
                                    'TaxIncluded' => $taxIncludedVal,
                                    'product_image' => $imageUrl,
                                    'productweight'=> round($itemWeightInKg, 4),
                                    'courier_id' => $courier->id,
                                    'status' => 1,
                                    'virtual_product' => 0,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ]);
                            }
                        }
                    }

                    $syncedCount++;
                });
            }

            if ($request->ajax() || $request->wantsJson()) {
                if ($syncedCount === 0) {
                    return response()->json([
                        'success' => true,
                        'message' => "No new orders found to sync from Shopify."
                    ]);
                }
                return response()->json([
                    'success' => true,
                    'message' => "Successfully synced {$syncedCount} new orders from Shopify."
                ]);
            }
            if ($syncedCount === 0) {
                return redirect()->back()->with('success', "No new orders found to sync from Shopify.");
            }
            return redirect()->back()->with('success', "Successfully synced {$syncedCount} new orders from Shopify.");

        } catch (\Exception $e) {
            Log::error("Shopify Sync Error: " . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to sync orders: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to sync orders: ' . $e->getMessage());
        }
    }

    /**
     * Handle Webhooks from Shopify
     */
    public function handleWebhook(Request $request, $topic = null)
    {
        // 1. Detect topic and basic headers
        $topic = $request->header('X-Shopify-Topic', $topic);
        if ($topic) {
            $topic = str_replace('-', '/', $topic);
        }
        $hmacHeader = $request->header('X-Shopify-Hmac-Sha256');
        $webhookId = $request->header('X-Shopify-Webhook-Id');
        $shopDomain = $request->header('X-Shopify-Shop-Domain');
        $data = $request->getContent();

        // 2. Verify HMAC Signature (Crucial for Security)
        if (!$this->shopifyService->verifyWebhook($data, $hmacHeader)) {
            Log::error("Shopify Webhook HMAC Verification Failed", [
                'topic' => $topic,
                'shop' => $shopDomain,
                'webhook_id' => $webhookId,
                'header' => $hmacHeader
            ]);
            // Guidelines: Return 401 for unauthorized requests
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // 3. Handle Duplicate Webhooks (Recommended)
        // Using cache to prevent processing the same webhook twice within 24 hours
        if ($webhookId && \Illuminate\Support\Facades\Cache::has("shopify_webhook_{$webhookId}")) {
            return response()->json(['message' => 'Duplicate webhook ignored'], 200);
        }
        if ($webhookId) {
            \Illuminate\Support\Facades\Cache::put("shopify_webhook_{$webhookId}", true, now()->addDay());
        }

        $payload = json_decode($data, true);

        // 4. Handle Mandatory Compliance Webhooks
        // These MUST return 200 OK quickly.
        switch ($topic) {
            case 'customers/data_request':
                Log::info("Shopify Compliance: customers/data_request", ['payload' => $payload]);
                return response()->json(['message' => 'Data request received'], 200);

            case 'customers/redact':
                Log::info("Shopify Compliance: customers/redact", ['payload' => $payload]);
                return response()->json(['message' => 'Customer redact received'], 200);

            case 'shop/redact':
                Log::info("Shopify Compliance: shop/redact", ['payload' => $payload]);
                if ($shopDomain) {
                    ShopifyIntegration::where('shop_url', $shopDomain)->update(['is_active' => false]);
                }
                return response()->json(['message' => 'Shop redact received'], 200);
        }

        // 5. Process Functional Webhooks
        // Ideally, these should be dispatched to a Background Job for asynchronous processing.
        // For now, we process them synchronously but ensure we log everything.
        try {
            switch ($topic) {
                case 'orders/create':
                    $integration = ShopifyIntegration::where('shop_url', $shopDomain)->first();
                    if ($integration) {
                        $this->processWebhookOrder($payload, $integration);
                    }
                    break;
                    
                case 'orders/updated':
                    $integration = ShopifyIntegration::where('shop_url', $shopDomain)->first();
                    if ($integration) {
                        $this->processWebhookOrderUpdate($payload, $integration);
                    }
                    break;

                case 'orders/cancelled':
                    $integration = ShopifyIntegration::where('shop_url', $shopDomain)->first();
                    if ($integration) {
                        $this->processWebhookOrderCancel($payload, $integration);
                    }
                    break;
                    
                case 'products/update':
                    // Logic to update product
                    break;
            }
        } catch (\Exception $e) {
            Log::error("Shopify Webhook Processing Error", [
                'topic' => $topic,
                'error' => $e->getMessage()
            ]);
            // Even if processing fails, we usually return 200 unless we want Shopify to retry
            return response()->json(['message' => 'Webhook received but processing failed'], 200);
        }

        return response()->json(['message' => 'Webhook processed'], 200);
    }
    /**
     * Helper to process Order JSON from Webhooks (REST format)
     */
    private function processWebhookOrder($order, $integration)
    {
        $shopifyId = (string) $order['id'];

        // Acquire an atomic lock for 15 seconds to prevent race condition when orders/create and orders/updated arrive at the exact same millisecond
        $lockKey = "shopify_order_lock_{$integration->user_id}_{$shopifyId}";
        $lock = Cache::lock($lockKey, 15);

        try {
            // Wait up to 5 seconds to acquire the lock
            $lock->block(5, function () use ($order, $integration, $shopifyId) {
                // Check if already synced for this specific vendor
                $exists = Courier::where('vendor_id', $integration->user_id)
                    ->where('shopify_id', $shopifyId)
                    ->exists();
                if ($exists) {
                    Log::info("Shopify Webhook: Order already exists, skipping duplicate creation", ['shopify_id' => $shopifyId]);
                    return;
                }

                DB::transaction(function () use ($order, $integration, $shopifyId) {
                    // Double check within transaction
                    $existsInTx = Courier::where('vendor_id', $integration->user_id)
                        ->where('shopify_id', $shopifyId)
                        ->lockForUpdate()
                        ->exists();
                    if ($existsInTx) return;

                    // 1. Create Courier Order
                    // PENDING / PARTIALLY_PAID -> COD, PAID -> prepaid
                    $status = strtoupper($order['financial_status'] ?? '');
                    $totalAmount = (float) ($order['total_price'] ?? 0);
                    $totalOutstanding = isset($order['total_outstanding']) ? (float)$order['total_outstanding'] : null;

                    if ($status === 'PARTIALLY_PAID' || ($totalOutstanding !== null && $totalOutstanding > 0 && $status !== 'PAID')) {
                        $isCod = true;
                        $codAmt = $totalOutstanding > 0 ? $totalOutstanding : $totalAmount;
                    } elseif ($status === 'PENDING') {
                        $isCod = true;
                        $codAmt = $totalAmount;
                    } else {
                        $isCod = false;
                        $codAmt = 0;
                    }

                    // Calculate total weight in grams
                    $totalWeightGrams = 0;
                    if (isset($order['line_items']) && is_array($order['line_items'])) {
                        foreach ($order['line_items'] as $item) {
                            $qty = (int) ($item['quantity'] ?? 1);
                            $grams = (float) ($item['grams'] ?? 0);
                            if ($grams > 0) {
                                $totalWeightGrams += ($grams * $qty);
                            }
                        }
                    }
                    if ($totalWeightGrams == 0 && isset($order['total_weight']) && (float)$order['total_weight'] > 0) {
                        $totalWeightGrams = (float)$order['total_weight'];
                    }

                    $totalTax = (float) ($order['total_tax'] ?? $order['current_total_tax'] ?? $order['total_tax_set']['shop_money']['amount'] ?? 0);
                    $shippingCharges = (float) ($order['total_shipping_price_set']['shop_money']['amount'] ?? ($order['shipping_lines'][0]['price'] ?? 0));

                    // Check if 100% shipping discount application is present
                    $has100PercentShippingDiscount = false;
                    if (isset($order['discount_applications']) && is_array($order['discount_applications'])) {
                        foreach ($order['discount_applications'] as $discApp) {
                            $targetType = strtoupper($discApp['target_type'] ?? '');
                            $pct = isset($discApp['value']) && ($discApp['value_type'] ?? '') === 'percentage' ? (float)$discApp['value'] : null;
                            if ($targetType === 'SHIPPING_LINE' && $pct !== null && $pct == 100.0) {
                                $has100PercentShippingDiscount = true;
                                break;
                            }
                        }
                    }

                    if ($has100PercentShippingDiscount) {
                        $shippingCharges = 0;
                    }

                    // Calculate courier level custom discount from discount_allocations
                    // and Amt_off (from discount_allocations with 'code' and allocation_method 'across')
                    $totalCourierDiscount = 0;
                    $totalAmtOff = 0;
                    if (isset($order['line_items']) && is_array($order['line_items'])) {
                        foreach ($order['line_items'] as $item) {
                            if (isset($item['discount_allocations']) && is_array($item['discount_allocations'])) {
                                foreach ($item['discount_allocations'] as $allocation) {
                                    $discIndex = $allocation['discount_application_index'] ?? null;
                                    $discApp = ($discIndex !== null && isset($order['discount_applications'][$discIndex])) ? $order['discount_applications'][$discIndex] : null;
                                    $allocMethod = strtolower($discApp['allocation_method'] ?? '');
                                    $amount = (float) ($allocation['amount'] ?? 0);

                                    if ($discApp && !empty($discApp['title'])) {
                                        $totalCourierDiscount += $amount;
                                    } elseif ($discApp && !empty($discApp['code']) && $allocMethod === 'across') {
                                        $totalAmtOff += $amount;
                                    }
                                }
                            }
                        }
                    }

                    $taxesIncluded = isset($order['taxes_included']) ? (bool) $order['taxes_included'] : false;
                    $taxIncludedVal = $taxesIncluded ? 1 : 0;

                    $warehouseId = $this->resolveWarehouseId($integration->user_id);

                    $courier = Courier::create([
                        'vendor_id' => $integration->user_id,
                        'warehouse_id' => $warehouseId,
                        'order_id' => time(),
                        'shopify_id' => $shopifyId,
                        'spid' => $order['name'] ?? null,
                        'payment_method' => $isCod ? 'COD' : 'Prepaid',
                        'courier_category' => 'B2C',
                        'courier_type' => 'Forward',
                        'transport_mode' => 'Surface',
                        'weight' => round($totalWeightGrams, 2),
                        'length' => 0,
                        'breadth' => 0,
                        'height' => 0,
                        'vol_weight' => round($totalWeightGrams / 1000, 3),
                        'shipping_charges' => 0,
                        'shopify_shipping_charges' => $shippingCharges,
                        'tax_amount' => $totalTax,
                        'TaxIncluded' => $taxIncludedVal,
                        'discount' => $totalCourierDiscount,
                        'Amt_off' => $totalAmtOff,
                        'cod_amt' => $codAmt,
                        'seller_name' => null,
                        'status' => 0,
                        'courier_status' => 0,
                        'channels' => 'Shopify'
                    ]);

                    // 2. Create Billing/Shipping Detail
                    $shipAddress = $order['shipping_address'] ?? $order['billing_address'] ?? [];
                    $billAddress = $order['billing_address'] ?? $order['shipping_address'] ?? [];
                    
                    if (!empty($shipAddress) || !empty($billAddress)) {
                        $altRawPhone = $order['customer']['phone'] ?? '9316809586';
                        $altPhone = $this->cleanPhoneNumber($altRawPhone);

                        // Save Shipping Detail
                        if (!empty($shipAddress)) {
                            $shipName = ($shipAddress['first_name'] ?? '');
                            $shipLastName = ($shipAddress['last_name'] ?? '');
                            $shipRawPhone = $shipAddress['phone'] ?? ($order['customer']['phone'] ?? ($order['phone'] ?? '0000000000'));
                            $shipPhone = $this->cleanPhoneNumber($shipRawPhone);

                            CourierShippingDetail::create([
                                'courier_id' => $courier->id,
                                'first_name' => $shipName,
                                'last_name' => $shipLastName,
                                'phone' => $shipPhone,
                                'Alternative_phoneno' => $altPhone,
                                'address_1' => $shipAddress['address1'] ?? '',
                                'address_2' => $shipAddress['address2'] ?? '',
                                'city' => $shipAddress['city'] ?? '',
                                'state' => $shipAddress['province'] ?? '',
                                'pin_code' => $shipAddress['zip'] ?? '',
                            ]);
                        }

                        // Save Billing Detail (uses billing address, falls back to shipping address if billing was empty)
                        if (!empty($billAddress)) {
                            $billName = ($billAddress['first_name'] ?? '');
                            $billLastName = ($billAddress['last_name'] ?? '');
                            $billRawPhone = $billAddress['phone'] ?? ($order['customer']['phone'] ?? ($order['phone'] ?? '0000000000'));
                            $billPhone = $this->cleanPhoneNumber($billRawPhone);

                            $sameAsShipping = ($shipAddress == $billAddress) ? 'YES' : 'NO';

                            CourierBillingDetail::create([
                                'courier_id' => $courier->id,
                                'first_name' => $billName,
                                'last_name' => $billLastName,
                                'phone' => $billPhone,
                                'Alternative_phoneNo' => $altPhone,
                                'address_1' => $billAddress['address1'] ?? '',
                                'address_2' => $billAddress['address2'] ?? '',
                                'city' => $billAddress['city'] ?? '',
                                'state' => $billAddress['province'] ?? '',
                                'pin_code' => $billAddress['zip'] ?? '',
                                'same_as_shipping' => $sameAsShipping,
                            ]);
                        }
                    }

                    // 3. Create Products
                    if (isset($order['line_items'])) {
                        foreach ($order['line_items'] as $item) {
                            // Calculate line item product_discount from discount_allocations (not 'across')
                            $productDiscount = 0;
                            if (isset($item['discount_allocations']) && is_array($item['discount_allocations'])) {
                                foreach ($item['discount_allocations'] as $allocation) {
                                    $discIndex = $allocation['discount_application_index'] ?? null;
                                    $discApp = ($discIndex !== null && isset($order['discount_applications'][$discIndex])) ? $order['discount_applications'][$discIndex] : null;
                                    $allocMethod = strtolower($discApp['allocation_method'] ?? '');
                                    if ($discApp && !empty($discApp['code']) && $allocMethod !== 'across') {
                                        $productDiscount += (float) ($allocation['amount'] ?? 0);
                                    }
                                }
                            }

                            CourierProduct::create([
                                'courier_id' => $courier->id,
                                'name' => $item['title'],
                                'qty' => $item['quantity'],
                                'amount' => $item['price'] ?? 0,
                                'discount_amount' => $productDiscount,
                                'sku' => $item['sku'] ?? '',
                            ]);

                            $sku = $item['sku'] ?? '';
                            $imageUrl = $item['image']['src'] 
                                ?? $item['featured_image']['url'] 
                                ?? null;

                            // If image is missing in webhook payload, fetch it directly via Shopify GraphQL
                            if (!$imageUrl && (!empty($item['variant_id']) || !empty($item['product_id']))) {
                                $imageUrl = $this->shopifyService->getProductImage(
                                    $integration,
                                    $item['product_id'] ?? null,
                                    $item['variant_id'] ?? null
                                );
                            }

                            $itemGrams = (float) ($item['grams'] ?? 0);
                            $itemWeightInKg = $itemGrams > 0 ? ($itemGrams / 1000) : 0;



                            // Create product in catalog only if this SKU does not already exist for this user
                            $existingProduct = !empty($sku)
                                ? ProductMaster::where('user_id', $integration->user_id)->where('product_sku', $sku)->first()
                                : null;

                            if (!$existingProduct) {
                                ProductMaster::create([
                                    'user_id' => $integration->user_id,
                                    'product_sku' => $sku,
                                    'product_name' => $item['title'],
                                    'product_price' => $item['price'] ?? 0,
                                    'product_discount' => $productDiscount,
                                    'TaxIncluded' => $taxIncludedVal,
                                    'product_image' => $imageUrl,
                                    'productweight'=> round($itemWeightInKg, 4),
                                    'courier_id' => $courier->id,
                                    'status' => 1,
                                    'virtual_product' => 0,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ]);
                            }
                        }
                    }
                });
            });
        } catch (\Exception $e) {
            Log::error("Shopify Webhook processWebhookOrder Lock/Processing Error: " . $e->getMessage(), [
                'shopify_id' => $shopifyId
            ]);
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Helper to process Order Update JSON from Webhooks (REST format)
     */
    private function processWebhookOrderUpdate($order, $integration)
    {
        $shopifyId = (string) $order['id'];
        Log::info("Shopify Webhook processWebhookOrderUpdate started", [
            'shopify_id' => $shopifyId,
            'shop' => $integration->shop_url,
            'vendor_id' => $integration->user_id
        ]);
        Log::info("Shopify Webhook processWebhookOrderUpdate Raw Payload", [
            'order_payload' => $order
        ]);

        $courier = Courier::where('vendor_id', $integration->user_id)
            ->where('shopify_id', $shopifyId)
            ->first();

        if (!$courier) {
            Log::info("Shopify Webhook processWebhookOrderUpdate: Order not found locally, falling back to processWebhookOrder", [
                'shopify_id' => $shopifyId
            ]);
            // Fallback: If the order doesn't exist locally yet, create it.
            $this->processWebhookOrder($order, $integration);
            return;
        }

        // Auto-cancel locally if order has been fulfilled on Shopify by another app (e.g., Shiprocket)
        $fulfillmentStatus = $order['fulfillment_status'] ?? null;
        if (($fulfillmentStatus === 'fulfilled' || $fulfillmentStatus === 'partial') && $courier->courier_status === 0 && empty($courier->awb_number)) {
            Log::info("Shopify Webhook: Order has been fulfilled on Shopify externally. Automatically cancelling locally in ShippingXpress.", [
                'shopify_id' => $shopifyId,
                'courier_id' => $courier->id,
                'fulfillment_status' => $fulfillmentStatus
            ]);
            $oldStatus = $courier->courier_status;
            $courier->is_deleted = 0;
            $courier->courier_status = 2; // Cancelled
            $courier->save();

            \App\Models\TrackingHistory::create([
                'courier_id' => $courier->id,
                'old_status' => $oldStatus,
                'new_status' => 2,
                'status_message' => 'Order Automatically Cancelled (Fulfilled externally on Shopify)',
                'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
            ]);
            return;
        }

        DB::transaction(function () use ($order, $courier, $integration) {
            // 1. Calculate weight, taxes, shipping charges, discounts
            // Filter active line items (ignoring items with quantity <= 0 or current_quantity <= 0)
            $activeLineItems = [];
            if (isset($order['line_items']) && is_array($order['line_items'])) {
                foreach ($order['line_items'] as $item) {
                    // In Shopify order edits/refunds: 'current_quantity' or 'fulfillable_quantity' is 0 even if 'quantity' is 1!
                    $currentQty = isset($item['current_quantity']) ? (int)$item['current_quantity'] : (int)($item['quantity'] ?? 0);
                    if ($currentQty > 0) {
                        // Set active quantity to the current remaining quantity
                        $item['quantity'] = $currentQty;
                        $activeLineItems[] = $item;
                    }
                }
            }

            $totalWeightGrams = 0;
            foreach ($activeLineItems as $item) {
                $qty = (int) ($item['quantity'] ?? 1);
                $grams = (float) ($item['grams'] ?? 0);
                if ($grams > 0) {
                    $totalWeightGrams += ($grams * $qty);
                }
            }

            if ($totalWeightGrams == 0 && isset($order['total_weight']) && (float)$order['total_weight'] > 0) {
                $totalWeightGrams = (float)$order['total_weight'];
            }

            $totalTax = (float) ($order['current_total_tax'] ?? ($order['total_tax'] ?? ($order['total_tax_set']['shop_money']['amount'] ?? 0)));
            $shippingCharges = (float) ($order['total_shipping_price_set']['shop_money']['amount'] ?? ($order['shipping_lines'][0]['price'] ?? 0));

            // Check if 100% shipping discount application is present
            $has100PercentShippingDiscount = false;
            if (isset($order['discount_applications']) && is_array($order['discount_applications'])) {
                foreach ($order['discount_applications'] as $discApp) {
                    $targetType = strtoupper($discApp['target_type'] ?? '');
                    $pct = isset($discApp['value']) && ($discApp['value_type'] ?? '') === 'percentage' ? (float)$discApp['value'] : null;
                    if ($targetType === 'SHIPPING_LINE' && $pct !== null && $pct == 100.0) {
                        $has100PercentShippingDiscount = true;
                        break;
                    }
                }
            }
            if ($has100PercentShippingDiscount) {
                $shippingCharges = 0;
            }

            // Calculate courier level custom discount and Amt_off
            $totalCourierDiscount = 0;
            $totalAmtOff = 0;
            foreach ($activeLineItems as $item) {
                if (isset($item['discount_allocations']) && is_array($item['discount_allocations'])) {
                    foreach ($item['discount_allocations'] as $allocation) {
                        $discIndex = $allocation['discount_application_index'] ?? null;
                        $discApp = ($discIndex !== null && isset($order['discount_applications'][$discIndex])) ? $order['discount_applications'][$discIndex] : null;
                        $allocMethod = strtolower($discApp['allocation_method'] ?? '');
                        $amount = (float) ($allocation['amount'] ?? 0);

                        if ($discApp && !empty($discApp['title'])) {
                            $totalCourierDiscount += $amount;
                        } elseif ($discApp && !empty($discApp['code']) && $allocMethod === 'across') {
                            $totalAmtOff += $amount;
                        }
                    }
                }
            }

            $status = strtoupper($order['financial_status'] ?? '');
            // When orders are edited/items deleted in Shopify, 'current_total_price' contains the updated deducted total!
            $totalAmount = (float) ($order['current_total_price'] ?? ($order['total_price'] ?? 0));
            $totalOutstanding = isset($order['total_outstanding']) ? (float)$order['total_outstanding'] : null;

            if ($status === 'PARTIALLY_PAID' || ($totalOutstanding !== null && $totalOutstanding > 0 && $status !== 'PAID')) {
                $isCod = true;
                $codAmt = $totalOutstanding > 0 ? $totalOutstanding : $totalAmount;
            } elseif ($status === 'PENDING') {
                $isCod = true;
                $codAmt = $totalAmount;
            } else {
                $isCod = false;
                $codAmt = 0;
            }

            $taxesIncluded = isset($order['taxes_included']) ? (bool) $order['taxes_included'] : false;
            $taxIncludedVal = $taxesIncluded ? 1 : 0;

            // Update Courier header fields
            $courierUpdateData = [
                'payment_method' => $isCod ? 'COD' : 'Prepaid',
                'cod_amt' => $codAmt,
                'tax_amount' => $totalTax,
                'TaxIncluded' => $taxIncludedVal,
                'shopify_shipping_charges' => $shippingCharges,
                'discount' => $totalCourierDiscount,
                'Amt_off' => $totalAmtOff,
            ];

            // Only update weight if order not yet booked with courier
            if ($courier->courier_status === 0 && empty($courier->awb_number)) {
                $courierUpdateData['weight'] = round($totalWeightGrams, 2);
                $courierUpdateData['vol_weight'] = round($totalWeightGrams / 1000, 3);
            }

            $courier->update($courierUpdateData);

            Log::info("Shopify Webhook processWebhookOrderUpdate: Updated Courier fields", [
                'courier_id' => $courier->id,
                'data' => $courierUpdateData
            ]);

            // 2. Update Shipping/Billing Details (Name, Phone, Address1, Address2, City, State, Zip)
            $shipAddress = $order['shipping_address'] ?? $order['billing_address'] ?? [];
            $billAddress = $order['billing_address'] ?? $order['shipping_address'] ?? [];
            $customer = $order['customer'] ?? [];

            $altRawPhone = $customer['phone'] ?? ($order['customer']['phone'] ?? '9316809586');
            $altPhone = $this->cleanPhoneNumber($altRawPhone);

            // Update Shipping Details
            if (!empty($shipAddress) || !empty($customer)) {
                $shipName = $shipAddress['first_name'] ?? ($customer['first_name'] ?? '');
                $shipLastName = $shipAddress['last_name'] ?? ($customer['last_name'] ?? '');
                $shipRawPhone = $shipAddress['phone'] ?? ($customer['phone'] ?? ($order['phone'] ?? '0000000000'));
                $shipPhone = $this->cleanPhoneNumber($shipRawPhone);

                $courier->shippingDetail()->updateOrCreate(
                    ['courier_id' => $courier->id],
                    [
                        'first_name' => $shipName,
                        'last_name' => $shipLastName,
                        'phone' => $shipPhone,
                        'Alternative_phoneno' => $altPhone,
                        'address_1' => $shipAddress['address1'] ?? '',
                        'address_2' => $shipAddress['address2'] ?? '',
                        'city' => $shipAddress['city'] ?? '',
                        'state' => $shipAddress['province'] ?? '',
                        'pin_code' => $shipAddress['zip'] ?? '',
                    ]
                );
            }

            // Update Billing Details (uses billing address, falls back to shipping address if billing was empty)
            if (!empty($billAddress) || !empty($customer)) {
                $billName = $billAddress['first_name'] ?? ($customer['first_name'] ?? '');
                $billLastName = $billAddress['last_name'] ?? ($customer['last_name'] ?? '');
                $billRawPhone = $billAddress['phone'] ?? ($customer['phone'] ?? ($order['phone'] ?? '0000000000'));
                $billPhone = $this->cleanPhoneNumber($billRawPhone);

                $courier->billingDetail()->updateOrCreate(
                    ['courier_id' => $courier->id],
                    [
                        'first_name' => $billName,
                        'last_name' => $billLastName,
                        'phone' => $billPhone,
                        'Alternative_phoneNo' => $altPhone,
                        'address_1' => $billAddress['address1'] ?? '',
                        'address_2' => $billAddress['address2'] ?? '',
                        'city' => $billAddress['city'] ?? '',
                        'state' => $billAddress['province'] ?? '',
                        'pin_code' => $billAddress['zip'] ?? '',
                    ]
                );

                Log::info("Shopify Webhook processWebhookOrderUpdate: Updated Shipping/Billing details", [
                    'courier_id' => $courier->id,
                    'shipping_name' => ($shipAddress['first_name'] ?? '') . ' ' . ($shipAddress['last_name'] ?? ''),
                    'billing_name' => ($billAddress['first_name'] ?? '') . ' ' . ($billAddress['last_name'] ?? ''),
                    'shipping_phone' => $shipPhone ?? null,
                    'billing_phone' => $billPhone ?? null,
                    'Alternative_phoneno' => $altPhone,
                ]);
            }

            // 3. Update Products (Intelligent Upsert & Re-sync)
            // Only update products if order is unmanifested / unbooked
            if ($courier->courier_status === 0 && empty($courier->awb_number)) {
                $existingProducts = $courier->products()->get();
                $processedIds = [];

                foreach ($activeLineItems as $item) {
                    $sku = $item['sku'] ?? '';
                    $title = $item['title'] ?? '';
                    $qty = (int) ($item['quantity'] ?? 1);
                    $price = (float) ($item['price'] ?? 0);

                    // Calculate line item product_discount from discount_allocations (not 'across')
                    $productDiscount = 0;
                    if (isset($item['discount_allocations']) && is_array($item['discount_allocations'])) {
                        foreach ($item['discount_allocations'] as $allocation) {
                            $discIndex = $allocation['discount_application_index'] ?? null;
                            $discApp = ($discIndex !== null && isset($order['discount_applications'][$discIndex])) ? $order['discount_applications'][$discIndex] : null;
                            $allocMethod = strtolower($discApp['allocation_method'] ?? '');
                            if ($discApp && !empty($discApp['code']) && $allocMethod !== 'across') {
                                $productDiscount += (float) ($allocation['amount'] ?? 0);
                            }
                        }
                    }

                    // Find matching existing product in this order
                    // Prefer matching by SKU; if SKU is empty, match by product name
                    $matched = $existingProducts->first(function ($p) use ($sku, $title, $processedIds) {
                        if (in_array($p->id, $processedIds)) {
                            return false; // Already matched to another line item
                        }
                        if (!empty($sku)) {
                            return $p->sku === $sku;
                        }
                        return $p->name === $title;
                    });

                    if ($matched) {
                        // In-place UPDATE: Preserves the same row ID
                        $matched->update([
                            'name' => $title,
                            'qty' => $qty,
                            'amount' => $price,
                            'discount_amount' => $productDiscount,
                            'sku' => $sku,
                        ]);
                        $processedIds[] = $matched->id;
                    } else {
                        // INSERT newly added line item
                        $newProd = CourierProduct::create([
                            'courier_id' => $courier->id,
                            'name' => $title,
                            'qty' => $qty,
                            'amount' => $price,
                            'discount_amount' => $productDiscount,
                            'sku' => $sku,
                        ]);
                        $processedIds[] = $newProd->id;
                    }
                }

                // Delete any previous items that were removed in Shopify (or reduced to 0 qty)
                $courier->products()->whereNotIn('id', $processedIds)->delete();

                Log::info("Shopify Webhook processWebhookOrderUpdate: Products upserted and synced", [
                    'courier_id' => $courier->id,
                    'processed_product_ids' => $processedIds
                ]);
            }
        });
    }

    /**
     * Helper to process Order Cancel JSON from Webhooks (REST format)
     */
    private function processWebhookOrderCancel($order, $integration)
    {
        $shopifyId = (string) $order['id'];
        Log::info("Shopify Webhook processWebhookOrderCancel started", [
            'shopify_id' => $shopifyId,
            'shop' => $integration->shop_url,
            'vendor_id' => $integration->user_id
        ]);

        $courier = Courier::where('vendor_id', $integration->user_id)
            ->where('shopify_id', $shopifyId)
            ->first();

        if (!$courier) {
            Log::warning("Shopify Webhook processWebhookOrderCancel: Order not found locally", [
                'shopify_id' => $shopifyId
            ]);
            return;
        }

        // Replicate CourierOrderController cancellation logic
        $courierCompany = strtolower($courier->courier_company ?? '');
        $awbNumber = $courier->awb_number;

        if (empty($courierCompany) || empty($awbNumber)) {
            $oldStatus = $courier->courier_status;
            $courier->is_deleted = 0;
            $courier->courier_status = 2;
            $courier->save();

            \App\Models\TrackingHistory::create([
                'courier_id' => $courier->id,
                'old_status' => $oldStatus,
                'new_status' => 2,
                'status_message' => 'Order Cancelled via Shopify Webhook (No carrier details)',
                'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
            ]);
            
            Log::info("Shopify Webhook processWebhookOrderCancel: Order soft deleted and cancelled locally (No carrier details)");
            return;
        }

        // Call appropriate service based on courier company
        $result = null;
        switch ($courierCompany) {
            case 'xpressbees':
                $xpressbeeService = new \App\Services\XpressbeeShipmentService();
                $result = $xpressbeeService->cancelShipment($awbNumber, $courier->id);
                break;

            case 'delhivery':
                if ($courier->courier_category === 'B2B') {
                    $delhiveryB2BService = new \App\Services\DelhiveryB2BShipmentService();
                    $result = $delhiveryB2BService->cancelShipment($courier->lrnum ?? $awbNumber);
                } else {
                    $delhiveryService = new \App\Services\DelhiveryShipmentService();
                    $result = $delhiveryService->cancelShipment($awbNumber);
                }
                break;

            case 'ekart':
                $ekartService = new \App\Services\EkartShipmentService();
                $ekartService->setCourierName('ekart');
                $result = $ekartService->cancelShipment($awbNumber, $courier->id);
                break;

            case 'dtdc':
            case 'dtdc_surface':
            case 'dtdc_air':
                $dtdcService = new \App\Services\DTDCShipmentService();
                $result = $dtdcService->cancelShipment($awbNumber, $courier->id);
                break;

            case 'amazon':
                $amazonService = new \App\Services\Amazonservice();
                $result = $amazonService->cancelShipment($courier->shipping_id);
                break;

            case 'shadowfax':
                $shadowfaxService = new \App\Services\Shadowfaxservice();
                $result = $shadowfaxService->cancelShipment($awbNumber);
                break;

            default:
                $oldStatus = $courier->courier_status;
                $courier->is_deleted = 0;
                $courier->courier_status = 2;
                $courier->save();

                \App\Models\TrackingHistory::create([
                    'courier_id' => $courier->id,
                    'old_status' => $oldStatus,
                    'new_status' => 2,
                    'status_message' => 'Order Cancelled via Shopify Webhook (Unknown carrier)',
                    'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
                ]);
                break;
        }

        if ($result && $result['status']) {
            $oldStatus = $courier->courier_status;
            $courier->is_deleted = 0;
            $courier->courier_status = 2;
            $courier->save();

            \App\Models\TrackingHistory::create([
                'courier_id' => $courier->id,
                'old_status' => $oldStatus,
                'new_status' => 2,
                'status_message' => 'Order Cancelled via Shopify Webhook',
                'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
            ]);
            Log::info("Shopify Webhook processWebhookOrderCancel: Order cancelled successfully in Courier & SP");
        } else {
            Log::error("Shopify Webhook processWebhookOrderCancel: Courier cancellation failed", [
                'result' => $result
            ]);
        }
    }

    /**
     * Render Shopify Dashboard outside middleware
     */
    public function appIndex(Request $request)
    {
        $shop = $request->query('shop');
        Log::info('Shopify appIndex called', [
            'shop' => $shop,
            'query' => $request->all(),
            'headers' => $request->headers->all(),
        ]);

        if (!$shop) {
            return redirect()->route('login');
        }

        $shopDomain = str_replace(['https://', 'http://'], '', $shop);
        if (!str_contains($shopDomain, '.')) {
            $shopDomain .= '.myshopify.com';
        }

        // Check if store already exists & is active in DB
        $integration = ShopifyIntegration::where('shop_url', 'like', "%{$shopDomain}%")
            ->where('is_active', true)
            ->first();

        $allMatchingIntegrations = ShopifyIntegration::where('shop_url', 'like', "%{$shopDomain}%")->get();

        Log::info("Shopify DB Check in appIndex", [
            'searched_shopDomain' => $shopDomain,
            'raw_shop_param' => $shop,
            'found_count' => $allMatchingIntegrations->count(),
            'matching_records' => $allMatchingIntegrations->toArray(),
            'has_active_integration' => (bool)$integration,
            'integration_user_id' => $integration->user_id ?? null,
            'auth_check' => Auth::check(),
            'auth_id' => Auth::id()
        ]);

        // 1. If store ALREADY exists in database
        if ($integration && $integration->access_token) {
            if (Auth::check()) {
                return redirect()->route('dashboard');
            }
            return redirect()->route('login', ['shop' => $shop])->with('info', 'Please log in to your ShippingXpress account.');
        }

        // 2. If store does NOT exist in database -> Initiate OAuth for installation
        $shopName = str_replace('.myshopify.com', '', $shopDomain);
        $nonce = Str::random(16);
        $scopes = 'read_orders,write_orders,read_products,write_products,read_locations,read_customers,read_fulfillments,write_fulfillments,read_merchant_managed_fulfillment_orders,write_merchant_managed_fulfillment_orders,read_third_party_fulfillment_orders,write_third_party_fulfillment_orders';
        $redirectUri = route('shopify.callback');
        $authUrl = $this->shopifyService->getAuthUrl($shopName, $redirectUri, $scopes, $nonce);

        session(['shopify_nonce' => $nonce, 'shopify_shop' => $shopDomain]);

        // If request is embedded inside Shopify iframe, break out to top window
        if ($request->has('embedded') || $request->has('host') || $request->ajax()) {
            return response(
                "<!DOCTYPE html><html><head><script>window.top.location.href = " . json_encode($authUrl) . ";</script></head><body><p>Redirecting to install...</p></body></html>",
                200,
                ['Content-Type' => 'text/html', 'X-Shopify-Redirect-To' => $authUrl]
            );
        }

        // Direct browser navigation
        return redirect()->away($authUrl);
    }

    /**
     * Disconnect Shopify store
     */
    public function disconnect(Request $request)
    {
        $integration = ShopifyIntegration::where('user_id', Auth::id())->first();
        if ($integration) {
            $integration->delete();
            return redirect()->back()->with('success', 'Shopify store disconnected successfully!');
        }
        return redirect()->back()->with('error', 'No connected Shopify store found.');
    }

    /**
     * Helper to clean phone numbers and remove +91/91 prefix
     */
    private function cleanPhoneNumber($phone)
    {
        if (empty($phone)) {
            return '0000000000';
        }

        // Remove all non-numeric characters (spaces, dashes, plus, brackets, etc.)
        $cleaned = preg_replace('/[^0-9]/', '', (string) $phone);

        // If it starts with 91 and has 12 digits (e.g., 919876543210), strip the leading 91
        if (strlen($cleaned) === 12 && str_starts_with($cleaned, '91')) {
            $cleaned = substr($cleaned, 2);
        }
        // If it starts with 0 and has 11 digits (e.g., 09876543210), strip the leading 0
        elseif (strlen($cleaned) === 11 && str_starts_with($cleaned, '0')) {
            $cleaned = substr($cleaned, 1);
        }

        return !empty($cleaned) ? $cleaned : '0000000000';
    }

    /**
     * Resolve warehouse ID for user based on default or single warehouse rule:
     * 1. If user has a default warehouse (is_default = 1), return its ID.
     * 2. If user has only 1 warehouse (regardless of is_default), return its ID.
     * 3. Otherwise (multiple warehouses with no default, or no warehouse), return null.
     */
    private function resolveWarehouseId($userId)
    {
        if (empty($userId)) {
            return null;
        }

        $warehouses = Warehouse::where('contact_name', $userId)
            ->where('status', 1)
            ->get();

        if ($warehouses->isEmpty()) {
            return null;
        }

        // If user has only 1 warehouse, assign it
        if ($warehouses->count() === 1) {
            return $warehouses->first()->id;
        }

        // If user has multiple warehouses, check for default
        $defaultWarehouse = $warehouses->firstWhere('is_default', true);
        if ($defaultWarehouse) {
            return $defaultWarehouse->id;
        }

        return null;
    }
}

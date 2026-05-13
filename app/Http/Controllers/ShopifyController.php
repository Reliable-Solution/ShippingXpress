<?php

namespace App\Http\Controllers;

use App\Models\ShopifyIntegration;
use App\Services\ShopifyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\Courier;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use App\Models\CourierShippingDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $scopes = 'read_orders,write_orders,read_products,read_customers';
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
            return redirect()->route('dashboard')->with('error', 'Invalid Shopify session.');
        }

        $tokenData = $this->shopifyService->getAccessToken($shop, $code);

        Log::info("Shopify Token Exchange Response", ['data' => $tokenData]);

        if ($tokenData && isset($tokenData['access_token'])) {
            // $shop from Shopify is already the full domain (e.g. store.myshopify.com)
            ShopifyIntegration::updateOrCreate(
                ['user_id' => Auth::id(), 'shop_url' => $shop],
                [
                    'access_token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'] ?? null,
                    'expires_at' => isset($tokenData['expires_in']) ? now()->addSeconds($tokenData['expires_in']) : null,
                    'is_active' => true
                ]
            );

            return redirect()->route('dashboard')->with('success', 'Shopify store connected successfully!');
        }

        return redirect()->route('dashboard')->with('error', 'Failed to connect Shopify store.');
    }

    /**
     * Sync orders from Shopify
     */
    public function syncOrders()
    {
        $integration = ShopifyIntegration::where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();
        // dd($integration);
        if (!$integration) {
            return redirect()->back()->with('error', 'Please connect your Shopify store first.');
        }

        try {
            $shopifyOrders = $this->shopifyService->getOrdersGraphQL($integration);
            
            $syncedCount = 0;

            foreach ($shopifyOrders as $order) {
                // Extract numeric ID from GID (gid://shopify/Order/123456789)
                $shopifyId = (string) Str::afterLast($order['id'], '/');

                // Check if already synced
                $exists = Courier::where('shopify_id', $shopifyId)->exists();
                if ($exists) continue;

                DB::transaction(function () use ($order, $integration, $shopifyId, &$syncedCount) {
                    // 1. Create Courier Order
                    // Mapping displayFinancialStatus to payment method
                    // Usually PENDING financial status with manual payment means COD
                    $isCod = ($order['displayFinancialStatus'] === 'PENDING');
                    $totalAmount = $order['totalPriceSet']['shopMoney']['amount'] ?? 0;

                    $courier = Courier::create([
                        'vendor_id' => $integration->user_id,
                        'order_id' => 'SHP' . str_replace('#', '', $order['name']),
                        'shopify_id' => $shopifyId,
                        'payment_method' => $isCod ? 'COD' : 'prepaid',
                        'courier_category' => 'B2C',
                        'courier_type' => 'Forward',
                        'weight' => 0.5, // Default weight
                        'length' => 10,
                        'breadth' => 10,
                        'height' => 10,
                        'vol_weight' => 0.5,
                        'cod_amt' => $isCod ? $totalAmount : 0,
                        'seller_name' => $integration->shop_url,
                        'status' => 1,
                        'courier_status' => 0,
                    ]);

                    // 2. Create Billing/Shipping Detail
                    $address = $order['shippingAddress'] ?? $order['billingAddress'] ?? [];
                    
                    if (!empty($address)) {
                        CourierBillingDetail::create([
                            'courier_id' => $courier->id,
                            'first_name' => ($address['firstName'] ?? '') . ' ' . ($address['lastName'] ?? ''),
                            'phone' => $address['phone'] ?? '0000000000',
                            // 'email' => $order['email'] ?? '',
                            'address_1' => $address['address1'] ?? '',
                            'address_2' => $address['address2'] ?? '',
                            'city' => $address['city'] ?? '',
                            'state' => $address['province'] ?? '',
                            'pin_code' => $address['zip'] ?? '',
                            // 'country' => $address['country'] ?? 'India',
                        ]);
                    }

                    // 3. Create Products
                    if (isset($order['lineItems']['edges'])) {
                        foreach ($order['lineItems']['edges'] as $itemEdge) {
                            $item = $itemEdge['node'];
                            CourierProduct::create([
                                'courier_id' => $courier->id,
                                'name' => $item['title'],
                                'qty' => $item['quantity'],
                                'amount' => $item['originalUnitPriceSet']['shopMoney']['amount'] ?? 0,
                                'sku' => $item['sku'] ?? '',
                            ]);
                        }
                    }

                    $syncedCount++;
                });
            }

            return redirect()->back()->with('success', "Successfully synced {$syncedCount} new orders from Shopify.");

        } catch (\Exception $e) {
            Log::error("Shopify Sync Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to sync orders: ' . $e->getMessage());
        }
    }

    /**
     * Handle Webhooks from Shopify
     */
    public function handleWebhook(Request $request, $topic = null)
    {
        // Detect topic from header if not provided in URL
        $topic = $request->header('X-Shopify-Topic', $topic);
        
        $hmacHeader = $request->header('X-Shopify-Hmac-Sha256');
        $data = $request->getContent();

        if (!$this->shopifyService->verifyWebhook($data, $hmacHeader)) {
            Log::warning("Shopify Webhook Unauthorized", ['topic' => $topic]);
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $payload = json_decode($data, true);
        Log::info("Shopify Webhook Received", ['topic' => $topic]);

        // Handle specific topics
        switch ($topic) {
            case 'customers/data_request':
                // Process export request
                Log::info("Shopify Compliance: customers/data_request", ['payload' => $payload]);
                break;

            case 'customers/redact':
                // Delete customer data
                Log::info("Shopify Compliance: customers/redact", ['payload' => $payload]);
                break;

            case 'shop/redact':
                // Delete shop data
                Log::info("Shopify Compliance: shop/redact", ['payload' => $payload]);
                $shopDomain = $payload['shop_domain'] ?? null;
                if ($shopDomain) {
                    ShopifyIntegration::where('shop_url', $shopDomain)->update(['is_active' => false]);
                }
                break;

            case 'orders/create':
                // Logic to create order in ShippingXpress
                break;
                
            case 'products/update':
                // Logic to update product
                break;
        }

        return response()->json(['message' => 'Webhook processed']);
    }
}

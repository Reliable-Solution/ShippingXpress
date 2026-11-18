<?php

namespace App\Http\Controllers;

use App\Models\WordPressIntegration;
use App\Services\WordPressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Courier;
use App\Models\CourierBillingDetail;
use App\Models\CourierShippingDetail;
use App\Models\CourierProduct;
use App\Models\ProductMaster;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WordPressController extends Controller
{
    protected $wordPressService;

    public function __construct(WordPressService $wordPressService)
    {
        $this->wordPressService = $wordPressService;
    }

    /**
     * Initiate 1-Click Connect from WordPress Plugin (OAuth Initiation)
     * Query Params: store_url, callback_url, return_url
     */
    public function initiateOAuth(Request $request)
    {
        $storeUrl = $request->query('store_url') ?: $request->query('shop');
        $callbackUrl = $request->query('callback_url') ?: $request->query('return_url');

        if ($storeUrl && $callbackUrl) {
            Session::put('pending_wordpress_oauth', [
                'store_url' => rtrim($storeUrl, '/'),
                'callback_url' => $callbackUrl,
            ]);
        }

        // If not logged in, redirect to login/register with redirect back
        if (!Auth::check()) {
            return redirect()->route('login', [
                'redirect_to' => route('wordpress.oauth.authorize')
            ]);
        }

        return redirect()->route('wordpress.oauth.authorize');
    }

    /**
     * Show Authorization Screen or Auto-Authorize connected user
     */
    public function authorizeOAuth(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login', [
                'redirect_to' => route('wordpress.oauth.authorize')
            ]);
        }

        $user = Auth::user();
        $pending = Session::get('pending_wordpress_oauth');

        if (!$pending) {
            return redirect()->route('dashboard')->with('error', 'No active WordPress connection request found.');
        }

        // Generate user API token if not existing
        if (!$user->api_token) {
            $user->api_token = bin2hex(random_bytes(24));
            $user->save();
        }

        // Auto-create or link WordPress integration record
        $integration = WordPressIntegration::updateOrCreate(
            [
                'user_id' => $user->id,
                'store_url' => $pending['store_url']
            ],
            [
                'is_active' => true
            ]
        );

        Session::forget('pending_wordpress_oauth');

        // Redirect back to merchant's WordPress Admin with token and endpoint details
        $callbackUrl = $pending['callback_url'];
        $delimiter = strpos($callbackUrl, '?') !== false ? '&' : '?';
        $redirectBack = $callbackUrl . $delimiter . http_build_query([
            'sx_status'    => 'connected',
            'sx_api_token' => $user->api_token,
            'sx_user_id'   => $user->id,
            'sx_email'     => $user->email,
            'sx_store_url' => $pending['store_url'],
            'sx_api_base'  => url('/api')
        ]);

        return redirect()->away($redirectBack);
    }

    /**
     * Store WooCommerce API credentials (Manual fallback)
     */
    public function connect(Request $request)
    {
        $request->validate([
            'store_url' => 'required|url',
            'consumer_key' => 'required|string',
            'consumer_secret' => 'required|string',
        ]);

        $integration = WordPressIntegration::updateOrCreate(
            ['user_id' => Auth::id(), 'store_url' => $request->store_url],
            [
                'consumer_key' => $request->consumer_key,
                'consumer_secret' => $request->consumer_secret,
                'is_active' => true
            ]
        );

        // Automatically register webhooks
        $this->registerWooCommerceWebhooks($integration);

        return redirect()->route('admin.integrations')->with('success', 'WooCommerce store connected successfully!');
    }

    /**
     * Sync orders from WooCommerce
     */
    public function syncOrders()
    {
        $integration = WordPressIntegration::where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();

        if (!$integration) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Please connect your WooCommerce store first.'], 400);
            }
            return redirect()->back()->with('error', 'Please connect your WooCommerce store first.');
        }

        try {
            $wooOrders = $this->wordPressService->getOrders($integration);
            $baseTime = time();
            $syncedCount = 0;
            $wooOrders = array_values($wooOrders);

            Log::info("WooCommerce REST API Sync Triggered", [
                'shop' => $integration->store_url,
                'order_count' => count($wooOrders),
                'orders_payload' => $wooOrders
            ]);

            foreach ($wooOrders as $index => $order) {
                if ($this->processWooOrder($order, $integration, $baseTime, $index)) {
                    $syncedCount++;
                }
            }

            if (request()->ajax() || request()->wantsJson()) {
                if ($syncedCount === 0) {
                    return response()->json([
                        'success' => true,
                        'message' => "No new orders found to sync from WooCommerce."
                    ]);
                }
                return response()->json([
                    'success' => true,
                    'message' => "Successfully synced {$syncedCount} new orders from WooCommerce."
                ]);
            }

            return redirect()->back()->with('success', "Successfully synced {$syncedCount} new orders from WooCommerce.");

        } catch (\Exception $e) {
            Log::error("WooCommerce Sync Error: " . $e->getMessage());
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to sync orders: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to sync orders: ' . $e->getMessage());
        }
    }

    public function registerWooCommerceWebhooks($integration)
    {
        $webhooks = [
            [
                'name'         => 'Shipping Xpress Order Created',
                'topic'        => 'order.created',
                'delivery_url' => url("/api/woo-webhook/{$integration->id}/order-created"),
                'secret'       => config('services.woocommerce.webhook_secret') ?: $integration->consumer_secret,
                'status'       => 'active',
            ],
            [
                'name'         => 'Shipping Xpress Order Updated',
                'topic'        => 'order.updated',
                'delivery_url' => url("/api/woo-webhook/{$integration->id}/order-updated"),
                'secret'       => config('services.woocommerce.webhook_secret') ?: $integration->consumer_secret,
                'status'       => 'active',
            ],
            [
                'name'         => 'Shipping Xpress Order Deleted',
                'topic'        => 'order.deleted',
                'delivery_url' => url("/api/woo-webhook/{$integration->id}/order-deleted"),
                'secret'       => config('services.woocommerce.webhook_secret') ?: $integration->consumer_secret,
                'status'       => 'active',
            ],
            [
                'name'         => 'Shipping Xpress Order Restored',
                'topic'        => 'order.restored',
                'delivery_url' => url("/api/woo-webhook/{$integration->id}/order-restored"),
                'secret'       => config('services.woocommerce.webhook_secret') ?: $integration->consumer_secret,
                'status'       => 'active',
            ],
        ];

        foreach ($webhooks as $webhook) {
            try {
                $response = Http::withBasicAuth(
                    $integration->consumer_key,
                    $integration->consumer_secret
                )->post(rtrim($integration->store_url, '/') . '/wp-json/wc/v3/webhooks', $webhook);

                if ($response->successful()) {
                    Log::info("WooCommerce Webhook Registered: " . $webhook['topic'], ['store' => $integration->store_url]);
                } else {
                    Log::warning("WooCommerce Webhook Registration response: " . $webhook['topic'], [
                        'response' => $response->body()
                    ]);
                }
            } catch (\Exception $e) {
                Log::error("WooCommerce Webhook Registration Exception: " . $webhook['topic'], ['error' => $e->getMessage()]);
            }
        }
    }

    /**
     * Handle WooCommerce Order Created Webhook
     */
    public function handleOrderCreatedWebhook(Request $request, $id)
    {
        $rawContent = $request->getContent();
        $order = $request->json()->all() ?: $request->all();

        Log::info("WordPress/WooCommerce Order Created Webhook Triggered", [
            'integration_id' => $id,
            'headers' => $request->headers->all(),
            'raw_content' => $rawContent,
            'payload' => $order
        ]);

        $integration = WordPressIntegration::find($id);
        if (!$integration) {
            Log::error("WordPress/WooCommerce Webhook: Integration ID #{$id} not found");
            return response()->json(['error' => 'Integration not found'], 404);
        }

        $wcId = $order['id'] ?? null;
        if (!$wcId) {
            Log::info("WordPress/WooCommerce Webhook ping or empty payload received", ['payload' => $order]);
            return response()->json(['status' => 'ignored', 'message' => 'No order ID present in payload'], 200);
        }

        $this->processWooOrder($order, $integration, time(), 0);

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle WooCommerce Order Updated Webhook
     */
    public function handleOrderUpdatedWebhook(Request $request, $id)
    {
        $order = $request->json()->all() ?: $request->all();

        Log::info("WooCommerce Webhook Received: order.updated", [
            'integration_id' => $id,
            'full_payload' => $order
        ]);

        $integration = WordPressIntegration::find($id);
        if (!$integration) {
            return response()->json(['error' => 'Integration not found'], 404);
        }

        $wcId = $order['id'] ?? null;
        if (!$wcId) {
            return response()->json(['status' => 'ignored', 'message' => 'No order ID present in payload'], 200);
        }

        $courier = Courier::where('vendor_id', $integration->user_id)
            ->where('wc_id', (string)$wcId)
            ->first();

        if ($courier) {
            $wcStatus = strtolower($order['status'] ?? '');
            if (in_array($wcStatus, ['cancelled', 'refunded', 'failed', 'trash'])) {
                $this->processWooOrderCancel($courier);
            } elseif ($courier->courier_status == 0 || $courier->status == 0) { // Still unfulfilled, sync updated customer/order details
                // 1. Update Shipping Details
                $shipping = !empty($order['shipping']['address_1']) ? $order['shipping'] : ($order['billing'] ?? []);
                $billing = !empty($order['billing']['address_1']) ? $order['billing'] : $shipping;

                $rawPhone = $shipping['phone'] ?? ($billing['phone'] ?? '0000000000');
                $phone = $this->cleanPhoneNumber($rawPhone);

                CourierShippingDetail::updateOrCreate(
                    ['courier_id' => $courier->id],
                    [
                        'first_name' => $shipping['first_name'] ?? $billing['first_name'] ?? '',
                        'last_name' => $shipping['last_name'] ?? $billing['last_name'] ?? '',
                        'company_name' => $shipping['company'] ?? $billing['company'] ?? '',
                        'address_1' => $shipping['address_1'] ?? $billing['address_1'] ?? '',
                        'address_2' => $shipping['address_2'] ?? $billing['address_2'] ?? '',
                        'city' => $shipping['city'] ?? $billing['city'] ?? '',
                        'state' => $shipping['state'] ?? $billing['state'] ?? '',
                        'pin_code' => $shipping['postcode'] ?? $billing['postcode'] ?? '',
                        'phone' => $phone,
                        'Alternative_phoneno' => '9316809586',
                    ]
                );

                // 2. Update Billing Details
                CourierBillingDetail::updateOrCreate(
                    ['courier_id' => $courier->id],
                    [
                        'first_name' => $billing['first_name'] ?? '',
                        'last_name' => $billing['last_name'] ?? '',
                        'company_name' => $billing['company'] ?? '',
                        'address_1' => $billing['address_1'] ?? '',
                        'address_2' => $billing['address_2'] ?? '',
                        'city' => $billing['city'] ?? '',
                        'state' => $billing['state'] ?? '',
                        'pin_code' => $billing['postcode'] ?? '',
                        'phone' => $phone,
                        'Alternative_phoneNo' => '9316809586',
                        'same_as_shipping' => 'YES',
                    ]
                );

                // 3. Update Order Financials & Line Items
                $wcStatus = strtolower($order['status'] ?? '');
                $paymentMethod = strtolower($order['payment_method'] ?? '');
                $isCod = in_array($wcStatus, ['pending', 'on-hold']) || in_array($paymentMethod, ['cod', 'bacs', 'cheque']);
                $totalTax = (float)($order['total_tax'] ?? 0);
                $shippingCharges = (float)($order['shipping_total'] ?? 0);
                $taxIncludedVal = !empty($order['prices_include_tax']) ? 'YES' : 'NO';

                // Calculate fee lines from WooCommerce
                $feeAmount = 0;
                $feeNames = [];
                if (!empty($order['fee_lines']) && is_array($order['fee_lines'])) {
                    foreach ($order['fee_lines'] as $fee) {
                        $feeAmount += (float)($fee['total'] ?? ($fee['amount'] ?? 0));
                        if (!empty($fee['name'])) {
                            $feeNames[] = $fee['name'];
                        }
                    }
                }
                $feeNameStr = !empty($feeNames) ? implode(', ', $feeNames) : null;

                // Process line items: compute unit price (from subtotal / qty), discount (subtotal - total), and line product totals
                $calcItemsTotal = 0;
                $calcDiscountTotal = 0;
                $totalOrderWeightGrams = 0;
                $maxDimensions = ['length' => 10, 'breadth' => 10, 'height' => 10];
                $processedItems = [];

                if (isset($order['line_items']) && is_array($order['line_items'])) {
                    foreach ($order['line_items'] as $item) {
                        $qty = (int)($item['quantity'] ?? 1) ?: 1;
                        $subtotal = (float)($item['subtotal'] ?? 0);
                        $total = (float)($item['total'] ?? 0);
                        $productId = $item['product_id'] ?? null;
                        $variationId = $item['variation_id'] ?? null;

                        // Product price (before discount) per unit
                        $unitPrice = ($qty > 0 && $subtotal > 0) ? round($subtotal / $qty, 2) : (float)($item['price'] ?? 0);
                        // Item discount (subtotal - total)
                        $itemDiscount = ($subtotal > $total) ? round($subtotal - $total, 2) : 0;
                        // Product line total after discount calculation
                        $lineProductTotal = $subtotal - $itemDiscount;

                        $calcItemsTotal += $lineProductTotal;
                        $calcDiscountTotal += $itemDiscount;

                        // Fetch product weight and dimensions from WooCommerce Product API: /wp-json/wc/v3/products/{id}
                        $productWeightKg = 0.5; // default 0.5 kg
                        $imageUrl = $item['image']['src'] ?? null;

                        if (!empty($productId)) {
                            $productDetails = $this->wordPressService->getProductDetails($integration, $productId, $variationId);
                            if ($productDetails && is_array($productDetails)) {
                                if (isset($productDetails['weight']) && is_numeric($productDetails['weight']) && (float)$productDetails['weight'] > 0) {
                                    $productWeightKg = (float)$productDetails['weight'];
                                }

                                if (!empty($productDetails['dimensions']) && is_array($productDetails['dimensions'])) {
                                    $dimL = (float)($productDetails['dimensions']['length'] ?? 0);
                                    $dimW = (float)($productDetails['dimensions']['width'] ?? 0);
                                    $dimH = (float)($productDetails['dimensions']['height'] ?? 0);
                                    if ($dimL > 0) $maxDimensions['length'] = max($maxDimensions['length'], $dimL);
                                    if ($dimW > 0) $maxDimensions['breadth'] = max($maxDimensions['breadth'], $dimW);
                                    if ($dimH > 0) $maxDimensions['height'] = max($maxDimensions['height'], $dimH);
                                }

                                if (empty($imageUrl)) {
                                    if (!empty($productDetails['image']['src'])) {
                                        $imageUrl = $productDetails['image']['src'];
                                    } elseif (!empty($productDetails['images'][0]['src'])) {
                                        $imageUrl = $productDetails['images'][0]['src'];
                                    }
                                }
                            }
                        }

                        // Accumulate weight in grams: weight in KG * 1000 * qty
                        $itemWeightGrams = round($productWeightKg * 1000 * $qty, 2);
                        $totalOrderWeightGrams += $itemWeightGrams;

                        $processedItems[] = [
                            'name' => $item['name'] ?? 'Product',
                            'qty' => $qty,
                            'unit_price' => $unitPrice,
                            'discount_amount' => $itemDiscount,
                            'sku' => $item['sku'] ?? '',
                            'image' => $imageUrl,
                            'weight_kg' => $productWeightKg,
                            'weight_grams' => $itemWeightGrams,
                        ];
                    }
                }

                if ($totalOrderWeightGrams <= 0) {
                    $totalOrderWeightGrams = 500;
                }

                $orderDiscount = ($calcDiscountTotal > 0) ? $calcDiscountTotal : (float)($order['discount_total'] ?? 0);
                $orderTotal = (float)($order['total'] ?? 0);
                if ($orderTotal <= 0 && $calcItemsTotal > 0) {
                    $orderTotal = $calcItemsTotal + $shippingCharges + $totalTax;
                    $orderTotal = $calcItemsTotal + $shippingCharges + $totalTax + $feeAmount;
                }

                $courier->update([
                    'payment_method' => $isCod ? 'COD' : 'Prepaid',
                    'woocommerce_shipping_charges' => $shippingCharges,
                    'fee_amount' => $feeAmount,
                    'fee_name' => $feeNameStr,
                    'tax_amount' => $totalTax,
                    'TaxIncluded' => $taxIncludedVal,
                    'discount' => 0,
                    'cod_amt' => $isCod ? $orderTotal : 0,
                    'weight' => $totalOrderWeightGrams,
                    'vol_weight' => round($totalOrderWeightGrams / 1000, 3),
                ]);

                // 4. Update Line Items
                if (!empty($processedItems)) {
                    CourierProduct::where('courier_id', $courier->id)->delete();
                    foreach ($processedItems as $pItem) {
                        CourierProduct::create([
                            'courier_id' => $courier->id,
                            'name' => $pItem['name'],
                            'qty' => $pItem['qty'],
                            'amount' => $pItem['unit_price'],
                            'discount_amount' => $pItem['discount_amount'],
                            'sku' => $pItem['sku'],
                        ]);
                    }
                }

                Log::info("WooCommerce Order Details Updated Successfully: #{$wcId} (Courier ID #{$courier->id})");
            }
        } else {
            // Import order if it doesn't exist yet
            $this->processWooOrder($order, $integration, time(), 0);
        }

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle WooCommerce Order Deleted Webhook
     */
    public function handleOrderDeletedWebhook(Request $request, $id)
    {
        $order = $request->json()->all() ?: $request->all();

        Log::info("WooCommerce Webhook Received: order.deleted", [
            'integration_id' => $id,
            'full_payload' => $order
        ]);

        $integration = WordPressIntegration::find($id);
        if (!$integration) {
            return response()->json(['error' => 'Integration not found'], 404);
        }

        $wcId = $order['id'] ?? null;
        if ($wcId) {
            $courier = Courier::where('vendor_id', $integration->user_id)
                ->where('wc_id', (string)$wcId)
                ->first();

            if ($courier) {
                $this->processWooOrderCancel($courier);
            }
        }

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle WooCommerce Order Restored Webhook
     */
    public function handleOrderRestoredWebhook(Request $request, $id)
    {
        $order = $request->json()->all() ?: $request->all();

        Log::info("WooCommerce Webhook Received: order.restored", [
            'integration_id' => $id,
            'full_payload' => $order
        ]);

        $integration = WordPressIntegration::find($id);
        if (!$integration) {
            return response()->json(['error' => 'Integration not found'], 404);
        }

        $wcId = $order['id'] ?? null;
        if ($wcId) {
            $courier = Courier::where('vendor_id', $integration->user_id)
                ->where('wc_id', (string)$wcId)
                ->first();

            if ($courier && ($courier->courier_status == 2 || $courier->status == 2)) {
                $courier->update([
                    'status' => 0,
                    'courier_status' => 0, // Reopen / Back to Pending
                ]);
            } elseif (!$courier) {
                $this->processWooOrder($order, $integration, time(), 0);
            }
        }

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Private helper to process and save a WooCommerce order
     */
    private function processWooOrder($order, $integration, $baseTime, $index)
    {
        if (empty($order) || !is_array($order)) {
            return false;
        }

        $wcId = $order['id'] ?? null;
        if (!$wcId) {
            return false;
        }

        // 1. Check if already synced (check wc_id for this vendor)
        $exists = Courier::where('vendor_id', $integration->user_id)
            ->where('wc_id', (string)$wcId)
            ->exists();
        
        if ($exists) {
            Log::info("WooCommerce order #{$wcId} skipped - already exists in system for vendor {$integration->user_id}");
            return false;
        }

        try {
            return DB::transaction(function () use ($order, $integration, $baseTime, $index, $wcId) {
                // Calculate from Line Items: Unit Price from Subtotal, Discount (Subtotal - Total), and Line Product Total
                $calcItemsTotal = 0;
                $calcDiscountTotal = 0;
                $totalOrderWeightGrams = 0;
                $maxDimensions = ['length' => 10, 'breadth' => 10, 'height' => 10];
                $processedItems = [];

                if (isset($order['line_items']) && is_array($order['line_items'])) {
                    foreach ($order['line_items'] as $item) {
                        $qty = (int)($item['quantity'] ?? 1) ?: 1;
                        $subtotal = (float)($item['subtotal'] ?? 0);
                        $total = (float)($item['total'] ?? 0);
                        $productId = $item['product_id'] ?? null;
                        $variationId = $item['variation_id'] ?? null;

                        // Product price before discount (unit price = subtotal / qty)
                        $unitPrice = ($qty > 0 && $subtotal > 0) ? round($subtotal / $qty, 2) : (float)($item['price'] ?? 0);
                        // Discount amount = subtotal - total
                        $itemDiscount = ($subtotal > $total) ? round($subtotal - $total, 2) : 0;
                        // Line item total after discount
                        $lineProductTotal = $subtotal - $itemDiscount;

                        $calcItemsTotal += $lineProductTotal;
                        $calcDiscountTotal += $itemDiscount;

                        // Fetch product weight and dimensions from WooCommerce Product API: /wp-json/wc/v3/products/{id}
                        $productWeightKg = 0.5; // default 0.5 kg
                        $imageUrl = $item['image']['src'] ?? null;
                        $itemLength = 0;
                        $itemWidth = 0;
                        $itemHeight = 0;

                        if (!empty($productId)) {
                            $productDetails = $this->wordPressService->getProductDetails($integration, $productId, $variationId);
                            if ($productDetails && is_array($productDetails)) {
                                if (isset($productDetails['weight']) && is_numeric($productDetails['weight']) && (float)$productDetails['weight'] > 0) {
                                    $productWeightKg = (float)$productDetails['weight'];
                                }

                                if (!empty($productDetails['dimensions']) && is_array($productDetails['dimensions'])) {
                                    $itemLength = (float)($productDetails['dimensions']['length'] ?? 0);
                                    $itemWidth = (float)($productDetails['dimensions']['width'] ?? 0);
                                    $itemHeight = (float)($productDetails['dimensions']['height'] ?? 0);
                                }

                                if (empty($imageUrl)) {
                                    if (!empty($productDetails['image']['src'])) {
                                        $imageUrl = $productDetails['image']['src'];
                                    } elseif (!empty($productDetails['images'][0]['src'])) {
                                        $imageUrl = $productDetails['images'][0]['src'];
                                    }
                                }
                            }
                        }

                        // Accumulate weight in grams: weight in KG * 1000 * qty
                        $itemWeightGrams = round($productWeightKg * 1000 * $qty, 2);
                        $totalOrderWeightGrams += $itemWeightGrams;

                        $processedItems[] = [
                            'name' => $item['name'] ?? 'Product',
                            'qty' => $qty,
                            'unit_price' => $unitPrice,
                            'discount_amount' => $itemDiscount,
                            'sku' => $item['sku'] ?? '',
                            'image' => $imageUrl,
                            'weight_kg' => $productWeightKg,
                            'weight_grams' => $itemWeightGrams,
                            'length' => $itemLength,
                            'width' => $itemWidth,
                            'height' => $itemHeight,
                        ];
                    }
                }

                if ($totalOrderWeightGrams <= 0) {
                    $totalOrderWeightGrams = 500; // default 500 grams (0.5 kg)
                }

                // 2. Create Courier Order
                $wcStatus = strtolower($order['status'] ?? '');
                $paymentMethod = strtolower($order['payment_method'] ?? '');
                $isCod = in_array($wcStatus, ['pending', 'on-hold']) || in_array($paymentMethod, ['cod', 'bacs', 'cheque']);
                $orderTotal = (float)($order['total'] ?? 0);
                $shippingCharges = (float)($order['shipping_total'] ?? 0);
                $totalTax = (float)($order['total_tax'] ?? 0);
                $taxIncludedVal = !empty($order['prices_include_tax']) ? 'YES' : 'NO';

                // Calculate fee lines from WooCommerce
                $feeAmount = 0;
                $feeNames = [];
                if (!empty($order['fee_lines']) && is_array($order['fee_lines'])) {
                    foreach ($order['fee_lines'] as $fee) {
                        $feeAmount += (float)($fee['total'] ?? ($fee['amount'] ?? 0));
                        if (!empty($fee['name'])) {
                            $feeNames[] = $fee['name'];
                        }
                    }
                }
                $feeNameStr = !empty($feeNames) ? implode(', ', $feeNames) : null;

                $orderDiscount = ($calcDiscountTotal > 0) ? $calcDiscountTotal : (float)($order['discount_total'] ?? 0);
                if ($orderTotal <= 0 && $calcItemsTotal > 0) {
                    $orderTotal = $calcItemsTotal + $shippingCharges + $totalTax;
                    $orderTotal = $calcItemsTotal + $shippingCharges + $totalTax + $feeAmount;
                }

                $generatedOrderId = ($baseTime ?: time()) . rand(100, 999) . $index;
                $warehouseId = $this->resolveWarehouseId($integration->user_id);

                $courier = Courier::create([
                    'vendor_id' => $integration->user_id,
                    'warehouse_id' => $warehouseId,
                    'order_id' => $generatedOrderId, 
                    'shopify_id' => null,
                    'spid' => null,
                    'payment_method' => $isCod ? 'COD' : 'Prepaid',
                    'transport_mode' => 'Surface',
                    'courier_category' => 'B2C',
                    'courier_type' => 'Forward',
                    'weight' => $totalOrderWeightGrams, // Total sum of line item weights in grams
                    'length' => 0,
                    'breadth' => 0,
                    'height' => 0,
                    'vol_weight' => round($totalOrderWeightGrams / 1000, 3),
                    'shipping_charges' => 0,
                    'woocommerce_shipping_charges' => $shippingCharges,
                    'shopify_shipping_charges' => 0,
                    'fee_amount' => $feeAmount,
                    'fee_name' => $feeNameStr,
                    'tax_amount' => $totalTax,
                    'TaxIncluded' => $taxIncludedVal,
                    'discount' => 0,
                    'cod_amt' => $isCod ? $orderTotal : 0,
                    'seller_name' => null,
                    'channels' => 'WooCommerce',
                    'wc_id' => (string)$wcId,
                    'status' => 0,
                    'courier_status' => 0,
                ]);

                // 3. Billing & Shipping Details
                $shipping = !empty($order['shipping']['address_1']) ? $order['shipping'] : ($order['billing'] ?? []);
                $billing = !empty($order['billing']['address_1']) ? $order['billing'] : $shipping;

                $rawPhone = $shipping['phone'] ?? ($billing['phone'] ?? '0000000000');
                $phone = $this->cleanPhoneNumber($rawPhone);

                CourierShippingDetail::create([
                    'courier_id' => $courier->id,
                    'first_name' => $shipping['first_name'] ?? $billing['first_name'] ?? '',
                    'last_name' => $shipping['last_name'] ?? $billing['last_name'] ?? '',
                    'company_name' => $shipping['company'] ?? $billing['company'] ?? '',
                    'address_1' => $shipping['address_1'] ?? $billing['address_1'] ?? '',
                    'address_2' => $shipping['address_2'] ?? $billing['address_2'] ?? '',
                    'city' => $shipping['city'] ?? $billing['city'] ?? '',
                    'state' => $shipping['state'] ?? $billing['state'] ?? '',
                    'pin_code' => $shipping['postcode'] ?? $billing['postcode'] ?? '',
                    'phone' => $phone,
                    'Alternative_phoneno' => '9316809586',
                ]);

                CourierBillingDetail::create([
                    'courier_id' => $courier->id,
                    'first_name' => $billing['first_name'] ?? '',
                    'last_name' => $billing['last_name'] ?? '',
                    'company_name' => $billing['company'] ?? '',
                    'address_1' => $billing['address_1'] ?? '',
                    'address_2' => $billing['address_2'] ?? '',
                    'city' => $billing['city'] ?? '',
                    'state' => $billing['state'] ?? '',
                    'pin_code' => $billing['postcode'] ?? '',
                    'phone' => $phone,
                    'Alternative_phoneNo' => '9316809586',
                    'same_as_shipping' => 'YES',
                ]);

                // 4. Create Line Item Products & ProductMaster Catalog
                foreach ($processedItems as $pItem) {
                    $sku = $pItem['sku'];
                    $imageUrl = $pItem['image'];
                    $itemWeightKg = $pItem['weight_kg'];

                    // A. Create CourierProduct line item
                    CourierProduct::create([
                        'courier_id' => $courier->id,
                        'name' => $pItem['name'],
                        'qty' => $pItem['qty'],
                        'amount' => $pItem['unit_price'],
                        'discount_amount' => $pItem['discount_amount'],
                        'sku' => $sku,
                    ]);

                    // B. Store in ProductMaster catalog if SKU does not already exist
                    if (!empty($sku)) {
                        try {
                            $existingProduct = ProductMaster::where('user_id', $integration->user_id)
                                ->where('product_sku', $sku)
                                ->first();

                            if (!$existingProduct) {
                                ProductMaster::create([
                                    'user_id' => $integration->user_id,
                                    'product_sku' => $sku,
                                    'product_name' => $pItem['name'],
                                    'product_price' => $pItem['unit_price'],
                                    'product_discount' => $pItem['discount_amount'],
                                    'TaxIncluded' => $taxIncludedVal,
                                    'product_image' => $imageUrl,
                                    'productweight' => $itemWeightKg, // Stored in KG per product in ProductMaster
                                    'length' => $pItem['length'] ?? 0,
                                    'width' => $pItem['width'] ?? 0,
                                    'height' => $pItem['height'] ?? 0,
                                    'courier_id' => $courier->id,
                                    'status' => 1,
                                    'virtual_product' => 0,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ]);
                            }
                        } catch (\Exception $e) {
                            Log::warning("Could not add product SKU {$sku} to ProductMaster: " . $e->getMessage());
                        }
                    }
                }

                Log::info("WooCommerce Order Synced Successfully: #{$wcId} -> Courier ID: {$courier->id}, Order ID: {$courier->order_id}");

                return true;
            });
        } catch (\Exception $e) {
            Log::error("Failed to process WooCommerce order #{$wcId}: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'order' => $order
            ]);
            return false;
        }
    }

    /**
     * Process WooCommerce Order Cancellation across unfulfilled and booked shipments
     */
    private function processWooOrderCancel($courier)
    {
        $courierCompany = strtolower($courier->courier_company ?? '');
        $awbNumber = $courier->awb_number;

        Log::info("Processing WooCommerce order cancellation for Courier #{$courier->id}", [
            'wc_id' => $courier->wc_id,
            'current_courier_status' => $courier->courier_status,
            'current_status' => $courier->status,
            'courier_company' => $courierCompany,
            'awb_number' => $awbNumber,
        ]);

        // If not booked with carrier or no AWB generated, simply cancel locally
        if (empty($courierCompany) || empty($awbNumber)) {
            $oldStatus = $courier->courier_status;
            $courier->update([
                'status' => 2,
                'courier_status' => 2, // Cancelled
            ]);

            try {
                \App\Models\TrackingHistory::create([
                    'courier_id' => $courier->id,
                    'old_status' => $oldStatus,
                    'new_status' => 2,
                    'status_message' => 'Order Cancelled via WooCommerce Webhook (No carrier details)',
                    'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString()]
                ]);
            } catch (\Exception $e) {
                // Ignore tracking history exception
            }

            Log::info("WooCommerce Webhook: Courier #{$courier->id} cancelled locally");
            return;
        }

        // Call carrier API to cancel booked shipment if AWB exists
        $result = null;
        try {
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
                    $result = ['status' => true];
                    break;
            }
        } catch (\Exception $e) {
            Log::error("Carrier cancellation exception for Courier #{$courier->id}: " . $e->getMessage());
        }

        // Update courier status to cancelled
        $oldStatus = $courier->courier_status;
        $courier->update([
            'status' => 2,
            'courier_status' => 2, // Cancelled
        ]);

        try {
            \App\Models\TrackingHistory::create([
                'courier_id' => $courier->id,
                'old_status' => $oldStatus,
                'new_status' => 2,
                'status_message' => 'Order Cancelled via WooCommerce Webhook',
                'tracking_data' => ['event' => 'order_cancelled', 'timestamp' => now()->toDateTimeString(), 'carrier_response' => $result]
            ]);
        } catch (\Exception $e) {
            // Ignore tracking history exception
        }

        Log::info("WooCommerce Webhook: Courier #{$courier->id} cancelled successfully (Carrier API called)");
    }

    /**
     * Disconnect WooCommerce store
     */
    public function disconnect(Request $request)
    {
        $integration = WordPressIntegration::where('user_id', Auth::id())->first();
        if ($integration) {
            // Delete associated webhooks
            $integration->webhooks()->delete();
            // Delete integration
            $integration->delete();
            return redirect()->back()->with('success', 'WooCommerce store disconnected successfully!');
        }
        return redirect()->back()->with('error', 'No connected WooCommerce store found.');
    }

    /**
     * Helper to clean phone numbers and remove +91/91 prefix
     */
    private function cleanPhoneNumber($phone)
    {
        if (empty($phone)) {
            return '0000000000';
        }

        $cleaned = preg_replace('/[^0-9]/', '', (string) $phone);

        if (strlen($cleaned) === 12 && str_starts_with($cleaned, '91')) {
            $cleaned = substr($cleaned, 2);
        } elseif (strlen($cleaned) === 11 && str_starts_with($cleaned, '0')) {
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

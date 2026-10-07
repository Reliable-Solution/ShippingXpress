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
     * Store WooCommerce API credentials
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

            return redirect()->back()->with('success', "Successfully synced {$syncedCount} new orders from WooCommerce.");

        } catch (\Exception $e) {
            Log::error("WooCommerce Sync Error: " . $e->getMessage());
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
        $order = $request->json()->all() ?: $request->all();

        Log::info("WooCommerce Webhook Received: order.created", [
            'integration_id' => $id,
            'full_payload' => $order
        ]);

        $integration = WordPressIntegration::find($id);
        if (!$integration) {
            return response()->json(['error' => 'Integration not found'], 404);
        }

        $wcId = $order['id'] ?? null;
        if (!$wcId) {
            Log::info("WooCommerce Webhook ping or empty payload received", ['payload' => $order]);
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
                if ($courier->status == 0) { // Unfulfilled
                    $courier->update(['status' => 2]); // Cancelled
                    Log::info("Cancelled courier order #{$courier->id} from WooCommerce updated webhook");
                }
            } elseif ($courier->status == 0) { // Still unfulfilled, sync updated customer/order details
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
                $paymentMethod = strtolower($order['payment_method'] ?? '');
                $isCod = in_array($paymentMethod, ['cod', 'bacs', 'cheque']);
                $totalTax = (float)($order['total_tax'] ?? 0);
                $shippingCharges = (float)($order['shipping_total'] ?? 0);
                $taxIncludedVal = !empty($order['prices_include_tax']) ? 'YES' : 'NO';

                // Process line items: compute unit price (from subtotal / qty), discount (subtotal - total), and line product totals
                $calcItemsTotal = 0;
                $calcDiscountTotal = 0;
                $processedItems = [];

                if (isset($order['line_items']) && is_array($order['line_items'])) {
                    foreach ($order['line_items'] as $item) {
                        $qty = (int)($item['quantity'] ?? 1) ?: 1;
                        $subtotal = (float)($item['subtotal'] ?? 0);
                        $total = (float)($item['total'] ?? 0);

                        // Product price (before discount) per unit
                        $unitPrice = ($qty > 0 && $subtotal > 0) ? round($subtotal / $qty, 2) : (float)($item['price'] ?? 0);
                        // Item discount (subtotal - total)
                        $itemDiscount = ($subtotal > $total) ? round($subtotal - $total, 2) : 0;
                        // Product line total after discount calculation
                        $lineProductTotal = $subtotal - $itemDiscount;

                        $calcItemsTotal += $lineProductTotal;
                        $calcDiscountTotal += $itemDiscount;

                        $processedItems[] = [
                            'name' => $item['name'] ?? 'Product',
                            'qty' => $qty,
                            'unit_price' => $unitPrice,
                            'discount_amount' => $itemDiscount,
                            'sku' => $item['sku'] ?? '',
                            'image' => $item['image']['src'] ?? null,
                        ];
                    }
                }

                $orderDiscount = ($calcDiscountTotal > 0) ? $calcDiscountTotal : (float)($order['discount_total'] ?? 0);
                $orderTotal = (float)($order['total'] ?? 0);
                if ($orderTotal <= 0 && $calcItemsTotal > 0) {
                    $orderTotal = $calcItemsTotal + $shippingCharges + $totalTax;
                }

                $courier->update([
                    'payment_method' => $isCod ? 'COD' : 'Prepaid',
                    'woocommerce_shipping_charges' => $shippingCharges,
                    'tax_amount' => $totalTax,
                    'TaxIncluded' => $taxIncludedVal,
                    'discount' => 0,
                    'cod_amt' => $isCod ? $orderTotal : 0,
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

            if ($courier && $courier->status == 0) {
                $courier->update(['status' => 2]); // Cancelled
                Log::info("Cancelled courier order #{$courier->id} from WooCommerce deleted webhook");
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

            if ($courier && $courier->status == 2) {
                $courier->update(['status' => 0]); // Reopen / Back to Pending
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
                $processedItems = [];

                if (isset($order['line_items']) && is_array($order['line_items'])) {
                    foreach ($order['line_items'] as $item) {
                        $qty = (int)($item['quantity'] ?? 1) ?: 1;
                        $subtotal = (float)($item['subtotal'] ?? 0);
                        $total = (float)($item['total'] ?? 0);

                        // Product price before discount (unit price = subtotal / qty)
                        $unitPrice = ($qty > 0 && $subtotal > 0) ? round($subtotal / $qty, 2) : (float)($item['price'] ?? 0);
                        // Discount amount = subtotal - total
                        $itemDiscount = ($subtotal > $total) ? round($subtotal - $total, 2) : 0;
                        // Line item total after discount
                        $lineProductTotal = $subtotal - $itemDiscount;

                        $calcItemsTotal += $lineProductTotal;
                        $calcDiscountTotal += $itemDiscount;

                        $processedItems[] = [
                            'name' => $item['name'] ?? 'Product',
                            'qty' => $qty,
                            'unit_price' => $unitPrice,
                            'discount_amount' => $itemDiscount,
                            'sku' => $item['sku'] ?? '',
                            'image' => $item['image']['src'] ?? null,
                        ];
                    }
                }

                // 2. Create Courier Order
                $paymentMethod = strtolower($order['payment_method'] ?? '');
                $isCod = in_array($paymentMethod, ['cod', 'bacs', 'cheque']);
                $orderTotal = (float)($order['total'] ?? 0);
                $shippingCharges = (float)($order['shipping_total'] ?? 0);
                $totalTax = (float)($order['total_tax'] ?? 0);
                $taxIncludedVal = !empty($order['prices_include_tax']) ? 'YES' : 'NO';

                $orderDiscount = ($calcDiscountTotal > 0) ? $calcDiscountTotal : (float)($order['discount_total'] ?? 0);
                if ($orderTotal <= 0 && $calcItemsTotal > 0) {
                    $orderTotal = $calcItemsTotal + $shippingCharges + $totalTax;
                }

                $generatedOrderId = ($baseTime ?: time()) . rand(100, 999) . $index;

                $courier = Courier::create([
                    'vendor_id' => $integration->user_id,
                    'order_id' => $generatedOrderId, 
                    'shopify_id' => null,
                    'spid' => null,
                    'payment_method' => $isCod ? 'COD' : 'Prepaid',
                    'transport_mode' => 'Surface',
                    'courier_category' => 'B2C',
                    'courier_type' => 'Forward',
                    'weight' => 0.5,
                    'length' => 10,
                    'breadth' => 10,
                    'height' => 10,
                    'vol_weight' => 0.2,
                    'shipping_charges' => 0,
                    'woocommerce_shipping_charges' => $shippingCharges,
                    'shopify_shipping_charges' => 0,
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
                                    'productweight' => 0.5,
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
}

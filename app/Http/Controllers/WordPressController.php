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
                'secret'       => config('services.woocommerce.webhook_secret'),
                'status'       => 'active',
            ],
            // [
            //     'name'         => 'Shipping Xpress Order Updated',
            //     'topic'        => 'order.updated',
            //     'delivery_url' => url("/api/woo-webhook/{$integration->id}/order-updated"),
            //     'secret'       => config('services.woocommerce.webhook_secret'),
            //     'status'       => 'active',
            // ],
        ];

        foreach ($webhooks as $webhook) {
            $response = Http::withBasicAuth(
                $integration->consumer_key,
                $integration->consumer_secret
            )->post(rtrim($integration->store_url, '/') . '/wp-json/wc/v3/webhooks', $webhook);

            if ($response->successful()) {
                // Save webhook ID in your DB for later reference
                $integration->webhooks()->create([
                    'woo_webhook_id' => $response->json()['id'],
                    'topic'          => $webhook['topic'],
                ]);
        }
    }
    }
    /**
     * Handle WooCommerce Order Created Webhook
     */
    public function handleOrderCreatedWebhook(Request $request, $id)
    {
        Log::info("WooCommerce Webhook Received: order.created", ['id' => $id]);

        $integration = WordPressIntegration::find($id);
        if (!$integration) {
            return response()->json(['error' => 'Integration not found'], 404);
        }

        $order = $request->all();
        $this->processWooOrder($order, $integration, time(), 0);

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Handle WooCommerce Order Updated Webhook
     */
    public function handleOrderUpdatedWebhook(Request $request, $id)
    {
        Log::info("WooCommerce Webhook Received: order.updated", ['id' => $id]);
        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Private helper to process and save a WooCommerce order
     */
    private function processWooOrder($order, $integration, $baseTime, $index)
    {
        // 1. Check if already synced
        $exists = Courier::where('vendor_id', $integration->user_id)
            ->where(function($q) use ($order) {
                $q->where('wc_id', (string)$order['id'])
                  ->orWhere('order_id', (string)($order['number'] ?? $order['id']));
            })
            ->exists();
        
        if ($exists) return false;

        return DB::transaction(function () use ($order, $integration, $baseTime, $index) {
            // 2. Create Courier Order
            $paymentMethod = strtolower($order['payment_method'] ?? '');
            $isCod = in_array($paymentMethod, ['cod', 'bacs', 'cheque']);
            $totalAmount = $order['total'] ?? 0;

            $courier = Courier::create([
                'vendor_id' => $integration->user_id,
                'order_id' => $baseTime + $index, 
                'shopify_id' => null,
                'payment_method' => $isCod ? 'COD' : 'prepaid',
                'transport_mode' => 'Surface',
                'courier_category' => 'B2C',
                'courier_type' => 'Forward',
                'weight' => 0,
                'length' => 0,
                'breadth' => 0,
                'height' => 0,
                'vol_weight' => 0,
                'cod_amt' => $isCod ? $totalAmount : 0,
                'seller_name' => null,
                'channels' => 'WooCommerce',
                'wc_id' => $order['id'],
                'status' => 0,
                'courier_status' => 0,
            ]);

            // 3. Create Shipping Detail
            $billing = $order['billing'] ?? [];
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
            ]);

            // 4. Create Billing Detail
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
            ]);

            // 5. Create Products
            if (isset($order['line_items']) && is_array($order['line_items'])) {
                foreach ($order['line_items'] as $item) {
                    CourierProduct::create([
                        'courier_id' => $courier->id,
                        'name' => $item['name'] ?? 'Product',
                        'qty' => $item['quantity'] ?? 1,
                        'amount' => $item['price'] ?? 0,
                        'sku' => $item['sku'] ?? '',
                    ]);
                }
            }

            return true;
        });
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

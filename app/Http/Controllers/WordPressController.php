<?php

namespace App\Http\Controllers;

use App\Models\WordPressIntegration;
use App\Services\WordPressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Courier;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        WordPressIntegration::updateOrCreate(
            ['user_id' => Auth::id(), 'store_url' => $request->store_url],
            [
                'consumer_key' => $request->consumer_key,
                'consumer_secret' => $request->consumer_secret,
                'is_active' => true
            ]
        );

        return redirect()->back()->with('success', 'WooCommerce store connected successfully!');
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
            $syncedCount = 0;

            foreach ($wooOrders as $order) {
                // Check if already synced (using WordPress ID as shopify_id equivalent or similar field)
                // We should probably add a 'wordpress_id' to couriers table or use shopify_id as a generic 'external_id'
                $exists = Courier::where('shopify_id', $order['id'])
                    ->where('seller_name', $integration->store_url)
                    ->exists();
                
                if ($exists) continue;

                DB::transaction(function () use ($order, $integration, &$syncedCount) {
                    // 1. Create Courier Order
                    // In the provided JSON, payment_method can be empty.
                    // We check for 'cod' specifically.
                    $isCod = (isset($order['payment_method']) && strtolower($order['payment_method']) === 'cod');
                    $totalAmount = $order['total'] ?? 0;

                    $courier = Courier::create([
                        'vendor_id' => $integration->user_id,
                        'order_id' => 'WOO' . ($order['number'] ?? $order['id']),
                        'shopify_id' => $order['id'], // Using this for external ID
                        'payment_method' => $isCod ? 'COD' : 'prepaid',
                        'courier_category' => 'B2C',
                        'courier_type' => 'Forward',
                        'weight' => 0.5,
                        'length' => 10,
                        'breadth' => 10,
                        'height' => 10,
                        'vol_weight' => 0.5,
                        'cod_amt' => $isCod ? $totalAmount : 0,
                        'seller_name' => $integration->store_url,
                        'status' => 1,
                        'courier_status' => 0,
                    ]);

                    // 2. Create Billing Detail
                    $billing = $order['billing'] ?? [];
                    $shipping = $order['shipping'] ?? [];
                    
                    // Combine first and last names
                    $firstName = ($shipping['first_name'] ?? $billing['first_name'] ?? '');
                    $lastName = ($shipping['last_name'] ?? $billing['last_name'] ?? '');
                    $fullName = trim($firstName . ' ' . $lastName);

                    CourierBillingDetail::create([
                        'courier_id' => $courier->id,
                        'first_name' => $fullName,
                        'phone' => $shipping['phone'] ?? $billing['phone'] ?? '0000000000',
                        // 'email' => $billing['email'] ?? '',
                        'address_1' => $shipping['address_1'] ?? $billing['address_1'] ?? '',
                        'address_2' => $shipping['address_2'] ?? $billing['address_2'] ?? '',
                        'city' => $shipping['city'] ?? $billing['city'] ?? '',
                        'state' => $shipping['state'] ?? $billing['state'] ?? '',
                        'pin_code' => $shipping['postcode'] ?? $billing['postcode'] ?? '',
                        // 'country' => $shipping['country'] ?? $billing['country'] ?? 'IN',
                    ]);

                    // 3. Create Products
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

                    $syncedCount++;
                });
            }

            return redirect()->back()->with('success', "Successfully synced {$syncedCount} new orders from WooCommerce.");

        } catch (\Exception $e) {
            Log::error("WooCommerce Sync Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to sync orders: ' . $e->getMessage());
        }
    }
}

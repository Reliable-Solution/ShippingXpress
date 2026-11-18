<?php

namespace App\Services;

use App\Models\WordPressIntegration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WordPressService
{
    /**
     * Fetch orders from WooCommerce
     */
    public function getOrders(WordPressIntegration $integration, $params = [])
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders';

        $defaultParams = [
            'per_page' => 50,
        ];

        $queryParams = array_merge($defaultParams, $params);

        if (!isset($queryParams['status'])) {
            $queryParams['status'] = 'any';
        }

        Log::info("WordPress/WooCommerce Fetch Orders Request", [
            'store_url' => $integration->store_url,
            'url' => $url,
            'params' => $queryParams
        ]);

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->get($url, $queryParams);

        if ($response->successful()) {
            $orders = $response->json();
            Log::info("WordPress/WooCommerce Orders Fetched Successfully", [
                'store_url' => $integration->store_url,
                'count' => is_array($orders) ? count($orders) : 0,
                'raw_response' => $orders
            ]);
            return $orders;
        }

        Log::error("WordPress/WooCommerce Get Orders Error", [
            'shop' => $integration->store_url,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return [];
    }

    /**
     * Fetch a single order from WooCommerce
     */
    public function getOrder(WordPressIntegration $integration, $orderId)
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders/' . $orderId;

        Log::info("WordPress/WooCommerce Fetch Single Order Request", [
            'store_url' => $integration->store_url,
            'order_id' => $orderId,
            'url' => $url
        ]);

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->get($url);

        if ($response->successful()) {
            $order = $response->json();
            Log::info("WordPress/WooCommerce Single Order Fetched Successfully", [
                'store_url' => $integration->store_url,
                'order_id' => $orderId,
                'response' => $order
            ]);
            return $order;
        }

        Log::error("WordPress/WooCommerce Get Single Order Error", [
            'shop' => $integration->store_url,
            'order_id' => $orderId,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return null;
    }

    /**
     * Update an order's status in WooCommerce (e.g., 'completed', 'processing', 'cancelled')
     */
    public function updateOrderStatus(WordPressIntegration $integration, $orderId, $status)
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders/' . $orderId;

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->put($url, ['status' => $status]);

        if ($response->successful()) {
            Log::info("WooCommerce Order Status Updated Successfully", [
                'order_id' => $orderId,
                'new_status' => $status
            ]);
            return ['success' => true, 'data' => $response->json()];
        }

        Log::error("WordPress/WooCommerce Update Order Status Error", [
            'shop' => $integration->store_url,
            'order_id' => $orderId,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return ['success' => false, 'message' => $response->body()];
    }

    /**
     * Fulfill an order in WooCommerce and attach carrier tracking information
     */
    public function fulfillOrder(WordPressIntegration $integration, $wcOrderId, $courierCompany, $awbNumber)
    {
        $trackingUrl = url("/track-order-url/{$awbNumber}");
        $companyName = ucwords(str_replace('_', ' ', $courierCompany));

        switch (strtolower($courierCompany)) {
            case 'delhivery':
            case 'delhivery_air':
                $companyName = "Delhivery";
                break;
            case 'xpressbees':
                $companyName = "Xpressbees";
                break;
            case 'ekart':
                $companyName = "Ekart Logistics";
                break;
            case 'dtdc':
            case 'dtdc_surface':
            case 'dtdc_air':
                $companyName = "DTDC";
                break;
            case 'amazon':
                $companyName = "Amazon Shipping";
                break;
            case 'shadowfax':
                $companyName = "Shadowfax";
                break;
        }

        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders/' . $wcOrderId;

        // 1. Update order status to completed and save tracking metadata
        $payload = [
            'status' => 'completed',
            'meta_data' => [
                ['key' => '_courier_company', 'value' => $companyName],
                ['key' => '_awb_number', 'value' => $awbNumber],
                ['key' => '_tracking_url', 'value' => $trackingUrl],
                ['key' => '_shippingxpress_fulfilled', 'value' => 'yes'],
            ]
        ];

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->put($url, $payload);

        // 2. Add customer-visible order note with tracking link
        $this->addOrderNote(
            $integration,
            $wcOrderId,
            "Your order has been shipped via {$companyName}. Tracking Number (AWB): {$awbNumber}. Track here: {$trackingUrl}",
            true
        );

        if ($response->successful()) {
            Log::info("WooCommerce Order Fulfilled & Tracking Added", [
                'order_id' => $wcOrderId,
                'courier' => $companyName,
                'awb' => $awbNumber
            ]);
            return ['success' => true, 'data' => $response->json()];
        }

        Log::error("WordPress/WooCommerce Fulfill Order Error", [
            'shop' => $integration->store_url,
            'order_id' => $wcOrderId,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return ['success' => false, 'message' => $response->body()];
    }

    /**
     * Cancel an order in WooCommerce
     */
    public function cancelOrder(WordPressIntegration $integration, $wcOrderId, $note = 'Order cancelled via ShippingXpress')
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders/' . $wcOrderId;

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->put($url, ['status' => 'cancelled']);

        if (!empty($note)) {
            $this->addOrderNote($integration, $wcOrderId, $note, false);
        }

        if ($response->successful()) {
            Log::info("WooCommerce Order Cancelled Successfully", ['order_id' => $wcOrderId]);
            return ['success' => true, 'data' => $response->json()];
        }

        Log::error("WordPress/WooCommerce Cancel Order Error", [
            'shop' => $integration->store_url,
            'order_id' => $wcOrderId,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return ['success' => false, 'message' => $response->body()];
    }

    /**
     * Add a note to a WooCommerce order (customer note or private staff note)
     */
    public function addOrderNote(WordPressIntegration $integration, $orderId, $note, $customerNote = false)
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders/' . $orderId . '/notes';

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->post($url, [
                'note' => $note,
                'customer_note' => (bool)$customerNote,
            ]);

        if ($response->successful()) {
            return ['success' => true, 'data' => $response->json()];
        }

        Log::error("WordPress/WooCommerce Add Order Note Error", [
            'shop' => $integration->store_url,
            'order_id' => $orderId,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return ['success' => false, 'message' => $response->body()];
    }

    /**
     * Update shipping & billing address on WooCommerce
     */
    public function updateOrderAddress(WordPressIntegration $integration, $orderId, array $addressData)
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/orders/' . $orderId;

        $shipping = [
            'first_name' => $addressData['first_name'] ?? '',
            'last_name' => $addressData['last_name'] ?? '',
            'address_1' => $addressData['address_1'] ?? '',
            'address_2' => $addressData['address_2'] ?? '',
            'city' => $addressData['city'] ?? '',
            'state' => $addressData['state'] ?? '',
            'postcode' => $addressData['pin_code'] ?? ($addressData['postcode'] ?? ''),
            'country' => $addressData['country'] ?? 'IN',
            'phone' => $addressData['phone'] ?? '',
        ];

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->put($url, ['shipping' => $shipping]);

        if ($response->successful()) {
            Log::info("WooCommerce Order Address Updated Successfully", ['order_id' => $orderId]);
            return ['success' => true, 'data' => $response->json()];
        }

        Log::error("WordPress/WooCommerce Update Order Address Error", [
            'shop' => $integration->store_url,
            'order_id' => $orderId,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return ['success' => false, 'message' => $response->body()];
    }

    /**
     * Fetch complete product details (weight, dimensions, images) from WooCommerce API
     */
    public function getProductDetails(WordPressIntegration $integration, $productId, $variationId = null)
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';

        // Check variation first if available
        if (!empty($variationId)) {
            $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/products/' . $productId . '/variations/' . $variationId;
            try {
                $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)->get($url);
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data) && is_array($data)) {
                        return $data;
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Could not fetch variation #{$variationId} from WooCommerce: " . $e->getMessage());
            }
        }

        // Fetch parent/simple product
        if (!empty($productId)) {
            $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/products/' . $productId;
            try {
                $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)->get($url);
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data) && is_array($data)) {
                        return $data;
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Could not fetch product #{$productId} from WooCommerce: " . $e->getMessage());
            }
        }

        return null;
    }

    /**
     * Fetch product details / featured image from WooCommerce
     */
    public function getProductImage(WordPressIntegration $integration, $productId, $variationId = null)
    {
        $data = $this->getProductDetails($integration, $productId, $variationId);
        if ($data) {
            if (!empty($data['image']['src'])) {
                return $data['image']['src'];
            }
            if (!empty($data['images']) && is_array($data['images']) && isset($data['images'][0]['src'])) {
                return $data['images'][0]['src'];
            }
        }

        return null;
    }

    /**
     * Register Webhook in WooCommerce
     */
    public function createWebhook(WordPressIntegration $integration, $topic, $deliveryUrl, $secret = null)
    {
        $apiVersion = $integration->api_version ?: 'wc/v3';
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $apiVersion . '/webhooks';

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->post($url, [
                'name' => 'ShippingXpress ' . str_replace('.', ' ', ucwords($topic)),
                'topic' => $topic,
                'delivery_url' => $deliveryUrl,
                'secret' => $secret ?: $integration->consumer_secret,
                'status' => 'active',
            ]);

        if ($response->successful()) {
            Log::info("WooCommerce Webhook Created", ['topic' => $topic, 'shop' => $integration->store_url]);
            return $response->json();
        }

        Log::error("WooCommerce Create Webhook Error", [
            'topic' => $topic,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return null;
    }
}

<?php

namespace App\Services;

use App\Models\ShopifyIntegration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShopifyService
{
    protected $apiKey;
    protected $apiSecret;
    protected $adminApiToken;

    public function __construct()
    {
        $this->apiKey = config('services.shopify.api_key');
        $this->apiSecret = config('services.shopify.api_secret');
        $this->adminApiToken = config('services.shopify.admin_api_token');
    }

    /**
     * Get the authorization URL for Shopify OAuth
     */
    public function getAuthUrl($shop, $redirectUri, $scopes, $nonce)
    {
        // Ensure $shop is just the name if we are appending .myshopify.com
        $shop = str_replace(['https://', 'http://', '.myshopify.com'], '', $shop);
        return "https://{$shop}.myshopify.com/admin/oauth/authorize?client_id={$this->apiKey}&scope={$scopes}&redirect_uri={$redirectUri}&state={$nonce}";
    }

    /**
     * Exchange the authorization code for an access token
     */
    public function getAccessToken($shop, $code)
    {
        $shop = str_replace(['https://', 'http://'], '', $shop);
        $url = "https://{$shop}/admin/oauth/access_token";

        $response = Http::post($url, [
            'client_id' => $this->apiKey,
            'client_secret' => $this->apiSecret,
            'code' => $code,
            'expiring' => 1,
        ]);

        if ($response->successful()) {
            return $response->json(); // Return full response including refresh_token and expires_in
        }

        Log::error("Shopify Access Token Error: " . $response->body());
        return null;
    }

    /**
     * Refresh the access token using the refresh token
     */
    public function refreshAccessToken(ShopifyIntegration $integration)
    {
        if (empty($integration->refresh_token)) {
            Log::warning("Shopify: Cannot refresh token because refresh_token is missing", [
                'shop' => $integration->shop_url
            ]);
            return null;
        }

        $url = "https://{$integration->shop_url}/admin/oauth/access_token";

        $apiKey = $integration->api_key ?: $this->apiKey;
        $apiSecret = $integration->api_secret ?: $this->apiSecret;

        $response = Http::post($url, [
            'client_id' => $apiKey,
            'client_secret' => $apiSecret,
            'refresh_token' => $integration->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $integration->update([
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'] ?? $integration->refresh_token,
                'expires_at' => now()->addSeconds($data['expires_in'] ?? 0),
                'is_active' => true,
            ]);
            Log::info("Shopify token auto-refreshed successfully", [
                'shop' => $integration->shop_url,
                'expires_at' => $integration->expires_at
            ]);
            return $data['access_token'];
        }

        $responseBody = $response->body();
        if (str_contains($responseBody, 'invalid_grant')) {
            Log::warning("Shopify: refresh_token invalidated (app uninstalled or access revoked). Marking inactive.", [
                'shop' => $integration->shop_url
            ]);
            $integration->update(['is_active' => false]);
        } else {
            Log::error("Shopify Refresh Token Error", [
                'shop' => $integration->shop_url,
                'status' => $response->status(),
                'body' => $responseBody
            ]);
        }

        return null;
    }

    /**
     * Exchange a legacy (non-expiring) offline access token for an expiring one.
     */
    public function migrateLegacyTokenToExpiring(ShopifyIntegration $integration)
    {
        $url = "https://{$integration->shop_url}/admin/oauth/access_token";

        $apiKey = $integration->api_key ?: $this->apiKey;
        $apiSecret = $integration->api_secret ?: $this->apiSecret;

        // Perform standard OAuth 2.0 Token Exchange for migration
        $response = Http::post($url, [
            'client_id' => $apiKey,
            'client_secret' => $apiSecret,
            'grant_type' => 'urn:ietf:params:oauth:grant-type:token-exchange',
            'subject_token' => $integration->access_token,
            'subject_token_type' => 'urn:ietf:params:oauth:token-type:access_token',
            'requested_token_type' => 'urn:shopify:params:oauth:token-type:offline-access-token',
            'expiring' => 1,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $integration->update([
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'] ?? $integration->refresh_token,
                'expires_at' => now()->addSeconds($data['expires_in'] ?? 0),
            ]);
            Log::info("Successfully migrated legacy Shopify token to expiring token for shop: {$integration->shop_url}");
            return $data['access_token'];
        }

        Log::error("Shopify Legacy Token Migration Error", [
            'shop' => $integration->shop_url,
            'status' => $response->status(),
            'body' => $response->body()
        ]);
        return null;
    }

    /**
     * Fetch orders from Shopify
     */
    public function getOrders(ShopifyIntegration $integration, $params = [])
    {
        // Use database token first, fallback to admin token from env if available
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        $isUsingAdminToken = empty($integration->access_token) && !empty($this->adminApiToken);

        // Check if token is expired (only if not using admin token from env)
        if (!$isUsingAdminToken && $integration->expires_at && $integration->expires_at->isPast()) {
            Log::info("Shopify Token Expired, refreshing...", ['shop' => $integration->shop_url]);
            $newToken = $this->refreshAccessToken($integration);
            if (!$newToken) return [];
            $accessToken = $newToken;
        }

        // Proactively migrate legacy non-expiring token to expiring token if refresh_token is missing
        if (!$isUsingAdminToken && empty($integration->refresh_token)) {
            $cacheKey = "shopify_migration_failed_" . md5($integration->shop_url);
            if (!\Illuminate\Support\Facades\Cache::has($cacheKey)) {
                Log::info("Shopify Legacy Token detected, migrating to expiring token...", ['shop' => $integration->shop_url]);
                $newToken = $this->migrateLegacyTokenToExpiring($integration);
                if ($newToken) {
                    $accessToken = $newToken;
                } else {
                    // Cache the failure for 2 hours to avoid spamming Shopify and slowing down requests
                    \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->addHours(2));
                }
            }
        }

        // Shopify API Versions are YYYY-MM (e.g., 2024-04). 2026-07 does not exist yet.
        $url = "https://{$integration->shop_url}/admin/api/2025-01/orders.json";

        Log::info("Shopify Fetching Orders Request", [
            'url' => $url,
            'params' => $params,
            'shop' => $integration->shop_url,
            'using_admin_token' => !empty($this->adminApiToken)
        ]);

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
        ])->get($url, $params);

        if ($response->successful()) {
            $orders = $response->json('orders');
            Log::info("Shopify Orders Fetched Successfully", ['count' => count($orders)]);
            return $orders;
        }

        Log::error("Shopify Get Orders Error", [
            'status' => $response->status(),
            'body' => $response->body(),
            'url' => $url
        ]);

        return [];
    }

    /**
     * Fetch orders from Shopify using GraphQL
     */
    public function getOrdersGraphQL(ShopifyIntegration $integration, $first = 50)
    {
        // Use database token first, fallback to admin token from env if available
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        $isUsingAdminToken = empty($integration->access_token) && !empty($this->adminApiToken);

        // Check if token is expired (only if not using admin token from env)
        if (!$isUsingAdminToken && $integration->expires_at && $integration->expires_at->isPast()) {
            Log::info("Shopify Token Expired, refreshing...", ['shop' => $integration->shop_url]);
            $newToken = $this->refreshAccessToken($integration);
            if (!$newToken) return [];
            $accessToken = $newToken;
        }

        // Proactively migrate legacy non-expiring token to expiring token if refresh_token is missing
        if (!$isUsingAdminToken && empty($integration->refresh_token)) {
            $cacheKey = "shopify_migration_failed_" . md5($integration->shop_url);
            if (!\Illuminate\Support\Facades\Cache::has($cacheKey)) {
                Log::info("Shopify Legacy Token detected, migrating to expiring token...", ['shop' => $integration->shop_url]);
                $newToken = $this->migrateLegacyTokenToExpiring($integration);
                if ($newToken) {
                    $accessToken = $newToken;
                } else {
                    // Cache the failure for 2 hours to avoid spamming Shopify and slowing down requests
                    \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->addHours(2));
                }
            }
        }

        $url = "https://{$integration->shop_url}/admin/api/2025-01/graphql.json";

        $query = <<<GQL
        {
          orders(first: {$first}, query: "fulfillment_status:unfulfilled") {
            edges {
              node {
                id
                name
                createdAt
                displayFulfillmentStatus
                displayFinancialStatus
                taxesIncluded
                email
                customer {
                  id
                  displayName
                  phone
                  numberOfOrders
                }
                totalPriceSet {
                  shopMoney {
                    amount
                    currencyCode
                  }
                }
                totalTaxSet {
                  shopMoney {
                    amount
                    currencyCode
                  }
                }
                totalWeight

                totalDiscountsSet {
                  shopMoney {
                    amount
                    currencyCode
                  }
                }

                discountApplications(first: 10) {
                  edges {
                    node {
                      allocationMethod
                      targetSelection
                      targetType
                      value {
                        ... on MoneyV2 {
                          amount
                          currencyCode
                        }
                        ... on PricingPercentageValue {
                          percentage
                        }
                      }
                      ... on DiscountCodeApplication {
                        code
                      }
                      ... on ManualDiscountApplication {
                        title
                        description
                      }
                      ... on AutomaticDiscountApplication {
                        title
                      }
                      ... on ScriptDiscountApplication {
                        title
                      }
                    }
                  }
                }

                totalShippingPriceSet {
                  shopMoney {
                    amount
                    currencyCode
                  }
                }
                shippingLines(first: 5) {
                  edges {
                    node {
                      title
                      code
                      source
                      originalPriceSet {
                        shopMoney {
                          amount
                          currencyCode
                        }
                      }
                      discountedPriceSet {
                        shopMoney {
                          amount
                          currencyCode
                        }
                      }
                    }
                  }
                }

                billingAddress {
                  firstName
                  lastName
                  phone
                  address1
                  address2
                  city
                  province
                  zip
                  country
                }
                shippingAddress {
                  firstName
                  lastName
                  phone
                  address1
                  address2
                  city
                  province
                  zip
                  country
                }

                lineItems(first: 50) {
                  edges {
                    node {
                      title
                      quantity
                      sku
                      variantTitle
                      originalUnitPriceSet {
                        shopMoney {
                          amount
                          currencyCode
                        }
                      }
                      discountedUnitPriceSet {
                        shopMoney {
                          amount
                          currencyCode
                        }
                      }

                      discountAllocations {
                        allocatedAmountSet {
                          shopMoney {
                            amount
                            currencyCode
                          }
                        }
                        discountApplication {
                          allocationMethod
                          targetSelection
                          targetType
                          ... on DiscountCodeApplication {
                            code
                          }
                          ... on ManualDiscountApplication {
                            title
                            description
                          }
                          ... on AutomaticDiscountApplication {
                            title
                          }
                          ... on ScriptDiscountApplication {
                            title
                          }
                        }
                      }

                      taxLines {
                        title
                        rate
                        ratePercentage
                        priceSet {
                          shopMoney {
                            amount
                            currencyCode
                          }
                        }
                      }
                      weight {
                        value
                        unit
                      }
                      image {
                        url
                      }
                      variant {
                        id
                        price
                        image {
                          url
                        }
                        product {
                          id
                          title
                          handle
                          status
                          vendor
                          productType
                          featuredImage {
                            url
                            altText
                          }
                        }
                      }
                    }
                  }
                }
              }
            }
          }
        }
        GQL;

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
        ])->post($url, ['query' => $query]);

        if ($response->successful()) {
            $data = $response->json();
            $orders = [];
            
            if (isset($data['data']['orders']['edges'])) {
                foreach ($data['data']['orders']['edges'] as $edge) {
                    $orders[] = $edge['node'];
                }
            }
            
            Log::info("Shopify GraphQL Orders Fetched", [
                'shop' => $integration->shop_url,
                'count' => count($orders),
                'sample_order' => !empty($orders) ? $orders[0] : null
            ]);
            return $orders;
        }

        Log::error("Shopify GraphQL Error", [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return [];
    }

    /**
     * Register Shopify Webhooks
     */
    public function registerWebhooks(ShopifyIntegration $integration)
    {
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        if (!$accessToken) {
            Log::error("Cannot register webhooks for {$integration->shop_url}: No access token available.");
            return false;
        }

        $topics = ['orders/create', 'orders/updated', 'orders/cancelled'];
        
        foreach ($topics as $topic) {
            $deliveryUrl = url("/shopify/webhook/" . str_replace('/', '-', $topic));
            
            $url = "https://{$integration->shop_url}/admin/api/2025-01/webhooks.json";

            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $accessToken,
            ])->post($url, [
                'webhook' => [
                    'topic' => $topic,
                    'address' => $deliveryUrl,
                    'format' => 'json'
                ]
            ]);

            if ($response->successful()) {
                Log::info("Successfully registered Shopify webhook: {$topic} for {$integration->shop_url}");
            } else {
                Log::error("Failed to register Shopify webhook: {$topic} for {$integration->shop_url}", [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        }
        return true;
    }

    /**
     * Verify Shopify Webhook HMAC
     */
    public function verifyWebhook($data, $hmacHeader)
    {
        $calculatedHmac = base64_encode(hash_hmac('sha256', $data, $this->apiSecret, true));
        return hash_equals($hmacHeader, $calculatedHmac);
    }

    /**
     * Cancel an order in Shopify using GraphQL
     */
    public function cancelOrder(ShopifyIntegration $integration, $shopifyId, $reason = 'CUSTOMER', $staffNote = 'Canceled via ShippingXpress')
    {
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        $isUsingAdminToken = empty($integration->access_token) && !empty($this->adminApiToken);

        // Check if token is expired (only if not using admin token from env)
        if (!$isUsingAdminToken && $integration->expires_at && $integration->expires_at->isPast()) {
            Log::info("Shopify Token Expired, refreshing for cancelOrder...", ['shop' => $integration->shop_url]);
            $newToken = $this->refreshAccessToken($integration);
            if (!$newToken) return ['success' => false, 'message' => 'Failed to refresh token'];
            $accessToken = $newToken;
        }

        $url = "https://{$integration->shop_url}/admin/api/2025-01/graphql.json";

        // 1. First check if order has active fulfillments, and cancel them
        $orderFulfillmentsQuery = <<<GQL
        query GetOrderFulfillments(\$id: ID!) {
          order(id: \$id) {
            id
            fulfillments {
              id
              status
            }
          }
        }
        GQL;

        $fulfillmentRes = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, [
            'query' => $orderFulfillmentsQuery,
            'variables' => [
                'id' => "gid://shopify/Order/" . $shopifyId
            ]
        ]);

        if ($fulfillmentRes->successful()) {
            $fData = $fulfillmentRes->json();
            $fulfillments = $fData['data']['order']['fulfillments'] ?? [];

            foreach ($fulfillments as $fulfillment) {
                // Cancel fulfillment if it is not already CANCELLED
                if (isset($fulfillment['status']) && strtoupper($fulfillment['status']) !== 'CANCELLED') {
                    Log::info("Shopify Cancelling Fulfillment before Order Cancel", [
                        'shopify_id' => $shopifyId,
                        'fulfillment_id' => $fulfillment['id'],
                        'status' => $fulfillment['status']
                    ]);

                    $cancelFulfillmentMutation = <<<GQL
                    mutation FulfillmentCancel(\$id: ID!) {
                      fulfillmentCancel(id: \$id) {
                        fulfillment {
                          id
                          status
                        }
                        userErrors {
                          field
                          message
                        }
                      }
                    }
                    GQL;

                    $cRes = Http::withHeaders([
                        'X-Shopify-Access-Token' => $accessToken,
                        'Content-Type' => 'application/json'
                    ])->post($url, [
                        'query' => $cancelFulfillmentMutation,
                        'variables' => [
                            'id' => $fulfillment['id']
                        ]
                    ]);

                    Log::info("Shopify Fulfillment Cancel Response", [
                        'fulfillment_id' => $fulfillment['id'],
                        'response' => $cRes->json()
                    ]);
                }
            }
        }

        // 2. Now proceed to cancel the order
        $query = <<<GQL
        mutation OrderCancel(\$orderId: ID!, \$notifyCustomer: Boolean, \$refundMethod: OrderCancelRefundMethodInput!, \$restock: Boolean!, \$reason: OrderCancelReason!, \$staffNote: String) {
          orderCancel(orderId: \$orderId, notifyCustomer: \$notifyCustomer, refundMethod: \$refundMethod, restock: \$restock, reason: \$reason, staffNote: \$staffNote) {
            job {
              id
              done
            }
            orderCancelUserErrors {
              field
              message
              code
            }
            userErrors {
              field
              message
            }
          }
        }
        GQL;

        $variables = [
            "orderId" => "gid://shopify/Order/" . $shopifyId,
            "notifyCustomer" => true,
            "refundMethod" => [
                "originalPaymentMethodsRefund" => true
            ],
            "restock" => true,
            "reason" => $reason,
            "staffNote" => $staffNote
        ];

        Log::info("Shopify Cancel Order Request Started", [
            'shopify_id' => $shopifyId,
            'shop' => $integration->shop_url
        ]);

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, [
            'query' => $query,
            'variables' => $variables
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            if (isset($data['data']['orderCancel'])) {
                $cancelData = $data['data']['orderCancel'];
                
                // Check if there are user errors (e.g. already canceled)
                if (!empty($cancelData['orderCancelUserErrors'])) {
                    Log::warning("Shopify Cancel Order User Errors", [
                        'shopify_id' => $shopifyId,
                        'shop' => $integration->shop_url,
                        'errors' => $cancelData['orderCancelUserErrors']
                    ]);
                    return [
                        'success' => false,
                        'message' => $cancelData['orderCancelUserErrors'][0]['message'],
                        'code' => $cancelData['orderCancelUserErrors'][0]['code'] ?? null,
                        'full_response' => $data
                    ];
                }

                // If job is returned, it was successful
                if (isset($cancelData['job']) && $cancelData['job'] !== null) {
                    Log::info("Shopify Cancel Order Success", [
                        'shopify_id' => $shopifyId,
                        'shop' => $integration->shop_url,
                        'job_id' => $cancelData['job']['id'] ?? null
                    ]);
                    return [
                        'success' => true,
                        'message' => 'Order cancel job queued successfully',
                        'job' => $cancelData['job'],
                        'full_response' => $data
                    ];
                }
            }
            
            Log::warning("Shopify Cancel Order: Unknown response format", [
                'shopify_id' => $shopifyId,
                'shop' => $integration->shop_url,
                'response' => $data
            ]);
            return [
                'success' => false,
                'message' => 'Unknown response format from Shopify',
                'full_response' => $data
            ];
        }

        Log::error("Shopify GraphQL Cancel Order Error", [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return [
            'success' => false,
            'message' => 'Shopify API Error: ' . $response->status()
        ];
    }

    /**
     * Update order address in Shopify using GraphQL
     */
    public function updateOrderAddress(ShopifyIntegration $integration, $shopifyId, $addressData)
    {
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        $isUsingAdminToken = empty($integration->access_token) && !empty($this->adminApiToken);

        if (!$isUsingAdminToken && $integration->expires_at && $integration->expires_at->isPast()) {
            $newToken = $this->refreshAccessToken($integration);
            if (!$newToken) return ['success' => false, 'message' => 'Token refresh failed'];
            $accessToken = $newToken;
        }

        if (!$isUsingAdminToken && empty($integration->refresh_token)) {
            $cacheKey = "shopify_migration_failed_" . md5($integration->shop_url);
            if (!\Illuminate\Support\Facades\Cache::has($cacheKey)) {
                $newToken = $this->migrateLegacyTokenToExpiring($integration);
                if ($newToken) {
                    $accessToken = $newToken;
                }
            }
        }

        $url = "https://{$integration->shop_url}/admin/api/2025-01/graphql.json";

        $query = <<<GQL
        mutation orderUpdate(\$input: OrderInput!) {
          orderUpdate(input: \$input) {
            order {
              id
            }
            userErrors {
              field
              message
            }
          }
        }
        GQL;

        $variables = [
            "input" => [
                "id" => "gid://shopify/Order/" . $shopifyId,
                "shippingAddress" => [
                    "address1" => $addressData['address_1'] ?? '',
                    "city" => $addressData['city'] ?? '',
                    "province" => $addressData['state'] ?? '',
                    "zip" => $addressData['pin_code'] ?? '',
                ]
            ]
        ];

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, [
            'query' => $query,
            'variables' => $variables
        ]);

        if ($response->successful()) {
            $data = $response->json();
            if (isset($data['data']['orderUpdate'])) {
                $updateData = $data['data']['orderUpdate'];
                if (!empty($updateData['userErrors'])) {
                    Log::warning("Shopify GraphQL Update Order User Errors", [
                        'errors' => $updateData['userErrors'],
                        'shopify_id' => $shopifyId
                    ]);
                    return [
                        'success' => false,
                        'message' => $updateData['userErrors'][0]['message'],
                        'full_response' => $data
                    ];
                }
                Log::info("Shopify GraphQL Update Order Success", ['shopify_id' => $shopifyId]);
                return [
                    'success' => true,
                    'message' => 'Order address updated successfully in Shopify',
                    'full_response' => $data
                ];
            }
        }

        Log::error("Shopify GraphQL Update Order Error", [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return [
            'success' => false,
            'message' => 'Shopify API Error'
        ];
    }

    /**
     * Mark an order as fulfilled in Shopify and add tracking info using GraphQL
     */
    public function fulfillOrder(ShopifyIntegration $integration, $shopifyId, $courierCompany, $awbNumber)
    {
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        $isUsingAdminToken = empty($integration->access_token) && !empty($this->adminApiToken);

        if (!$isUsingAdminToken && $integration->expires_at && $integration->expires_at->isPast()) {
            $newToken = $this->refreshAccessToken($integration);
            if (!$newToken) return ['success' => false, 'message' => 'Token refresh failed'];
            $accessToken = $newToken;
        }

        Log::info("Shopify Fulfill Order Request Started", [
            'shopify_id' => $shopifyId,
            'shop' => $integration->shop_url,
            'courier' => $courierCompany,
            'awb' => $awbNumber
        ]);

        // Use ShippingXpress's own unified public tracking page
        $trackingUrl = url("/track-order-url/{$awbNumber}");
        $companyName = ucwords($courierCompany);
        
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

        $url = "https://{$integration->shop_url}/admin/api/2025-01/graphql.json";

        // Step 1: Query the fulfillmentOrder ID
        $queryGetFulfillmentOrder = <<<GQL
        query getFulfillmentOrder(\$orderId: ID!) {
          order(id: \$orderId) {
            fulfillmentOrders(first: 5) {
              edges {
                node {
                  id
                  status
                  supportedActions {
                    action
                  }
                  assignedLocation {
                    name
                  }
                  deliveryMethod {
                    methodType
                  }
                }
              }
            }
          }
        }
        GQL;

        $responseGet = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, [
            'query' => $queryGetFulfillmentOrder,
            'variables' => [
                'orderId' => "gid://shopify/Order/" . $shopifyId
            ]
        ]);

        if (!$responseGet->successful()) {
            Log::error("Shopify Fulfill - Get Fulfillment Order ID Failed", [
                'status' => $responseGet->status(),
                'body' => $responseGet->body()
            ]);
            return ['success' => false, 'message' => 'Failed to retrieve Shopify fulfillment order ID'];
        }

        $getData = $responseGet->json();
        $edges = $getData['data']['order']['fulfillmentOrders']['edges'] ?? [];
        if (empty($edges)) {
            Log::warning("Shopify Fulfill - No fulfillment orders found", [
                'shopify_id' => $shopifyId,
                'raw_response' => $getData
            ]);
            return ['success' => false, 'message' => 'No unfulfilled items found for this order on Shopify'];
        }

        // Filter for open/in-progress fulfillment orders
        $validEdges = array_filter($edges, function ($edge) {
            return in_array($edge['node']['status'] ?? '', ['OPEN', 'IN_PROGRESS', 'SCHEDULED']);
        });

        if (empty($validEdges)) {
            Log::warning("Shopify Fulfill - No open fulfillment orders found", [
                'shopify_id' => $shopifyId,
                'existing_statuses' => array_column(array_column($edges, 'node'), 'status')
            ]);
            return ['success' => false, 'message' => 'Order is already fulfilled or closed on Shopify'];
        }

        $fulfillmentOrderId = reset($validEdges)['node']['id'];

        // Step 2: Call fulfillmentCreateV2
        $queryFulfill = <<<GQL
        mutation fulfillmentCreateV2(\$fulfillment: FulfillmentV2Input!) {
          fulfillmentCreateV2(fulfillment: \$fulfillment) {
            fulfillment {
              id
              status
            }
            userErrors {
              field
              message
            }
          }
        }
        GQL;

        $variablesFulfill = [
            "fulfillment" => [
                "lineItemsByFulfillmentOrder" => [
                    [
                        "fulfillmentOrderId" => $fulfillmentOrderId
                    ]
                ],
                "trackingInfo" => [
                    "company" => $companyName,
                    "number" => $awbNumber,
                    "url" => $trackingUrl
                ],
                "notifyCustomer" => true
            ]
        ];

        $responseFulfill = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, [
            'query' => $queryFulfill,
            'variables' => $variablesFulfill
        ]);

        if ($responseFulfill->successful()) {
            $fulfillData = $responseFulfill->json();
            if (isset($fulfillData['data']['fulfillmentCreateV2'])) {
                $result = $fulfillData['data']['fulfillmentCreateV2'];
                if (!empty($result['userErrors'])) {
                    $rawMsg = $result['userErrors'][0]['message'] ?? 'Shopify fulfillment failed';
                    
                    // Detect third-party fulfillment service / warehouse permission restriction
                    if (str_contains(strtolower($rawMsg), 'does not have access to the fulfillment order')) {
                        $friendlyMsg = "This order contains items assigned to an external 3rd-party fulfillment service / warehouse in Shopify (such as Snow City Warehouse). Please change the fulfillment location to a merchant location in Shopify Admin to fulfill via ShippingXpress.";
                        Log::warning("Shopify Fulfillment: Third-party fulfillment service restriction detected", [
                            'shopify_id' => $shopifyId,
                            'original_error' => $rawMsg,
                            'explanation' => $friendlyMsg
                        ]);
                    } else {
                        $friendlyMsg = $rawMsg;
                        Log::warning("Shopify Fulfillment User Errors", [
                            'shopify_id' => $shopifyId,
                            'errors' => $result['userErrors']
                        ]);
                    }

                    return [
                        'success' => false,
                        'message' => $friendlyMsg
                    ];
                }
                Log::info("Shopify Order Fulfilled Successfully", [
                    'shopify_id' => $shopifyId,
                    'awb' => $awbNumber,
                    'courier' => $companyName
                ]);
                return [
                    'success' => true,
                    'message' => 'Order fulfilled successfully in Shopify'
                ];
            }
        }

        Log::error("Shopify Fulfill - Fulfillment Mutation Failed", [
            'status' => $responseFulfill->status(),
            'body' => $responseFulfill->body()
        ]);

        return ['success' => false, 'message' => 'Shopify API Error'];
    }

    /**
     * Fetch product/variant featured image URL by product_id or variant_id using GraphQL
     */
    public function getProductImage(ShopifyIntegration $integration, $productId = null, $variantId = null)
    {
        $accessToken = $integration->access_token ?: $this->adminApiToken;
        $isUsingAdminToken = empty($integration->access_token) && !empty($this->adminApiToken);

        if (!$isUsingAdminToken && $integration->expires_at && $integration->expires_at->isPast()) {
            $newToken = $this->refreshAccessToken($integration);
            if (!$newToken) return null;
            $accessToken = $newToken;
        }

        $url = "https://{$integration->shop_url}/admin/api/2025-01/graphql.json";

        // 1. Query by variant first if variantId is provided
        if ($variantId) {
            $gidVariant = "gid://shopify/ProductVariant/" . $variantId;
            $queryVariant = <<<GQL
            query getVariantImage(\$id: ID!) {
              productVariant(id: \$id) {
                image {
                  url
                }
                product {
                  featuredImage {
                    url
                  }
                }
              }
            }
            GQL;

            try {
                $response = Http::withHeaders([
                    'X-Shopify-Access-Token' => $accessToken,
                    'Content-Type' => 'application/json'
                ])->post($url, [
                    'query' => $queryVariant,
                    'variables' => ['id' => $gidVariant]
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $variant = $data['data']['productVariant'] ?? null;
                    if ($variant) {
                        $imageUrl = $variant['image']['url'] ?? $variant['product']['featuredImage']['url'] ?? null;
                        if ($imageUrl) {
                            Log::info("Shopify Webhook: Fetched variant image", ['variant_id' => $variantId, 'image_url' => $imageUrl]);
                            return $imageUrl;
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Shopify getProductImage variant lookup error: " . $e->getMessage());
            }
        }

        // 2. Fallback to product query if variant image not found or only productId provided
        if ($productId) {
            $gidProduct = "gid://shopify/Product/" . $productId;
            $queryProduct = <<<GQL
            query getProductImage(\$id: ID!) {
              product(id: \$id) {
                featuredImage {
                  url
                }
              }
            }
            GQL;

            try {
                $response = Http::withHeaders([
                    'X-Shopify-Access-Token' => $accessToken,
                    'Content-Type' => 'application/json'
                ])->post($url, [
                    'query' => $queryProduct,
                    'variables' => ['id' => $gidProduct]
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $imageUrl = $data['data']['product']['featuredImage']['url'] ?? null;
                    if ($imageUrl) {
                        Log::info("Shopify Webhook: Fetched product featured image", ['product_id' => $productId, 'image_url' => $imageUrl]);
                        return $imageUrl;
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Shopify getProductImage product lookup error: " . $e->getMessage());
            }
        }

        return null;
    }
}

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
        $url = rtrim($integration->store_url, '/') . '/wp-json/' . $integration->api_version . '/orders';

        // Remove status from params if already set, to avoid conflict
        $defaultParams = [
            'per_page' => 50,
        ];

        // Merge params but let passed $params override defaults
        $queryParams = array_merge($defaultParams, $params);

        // Only add default status if not already in $params
        if (!isset($queryParams['status'])) {
            $queryParams['status'] = 'any';
        }

        $response = Http::withBasicAuth($integration->consumer_key, $integration->consumer_secret)
            ->get($url, $queryParams);

        if ($response->successful()) {
            return $response->json();
        }
        Log::error("WordPress/WooCommerce Get Orders Error", [
            'shop' => $integration->store_url,
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return [];
    }
}

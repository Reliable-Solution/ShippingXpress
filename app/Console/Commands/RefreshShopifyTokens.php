<?php

namespace App\Console\Commands;

use App\Models\ShopifyIntegration;
use App\Services\ShopifyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RefreshShopifyTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shopify:refresh-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically refresh expiring Shopify access tokens in the background';

    /**
     * Execute the console command.
     */
    public function handle(ShopifyService $shopifyService)
    {
        // Find stores that are active and have a refresh token expiring within the next 6 hours (or already expired)
        $integrations = ShopifyIntegration::where('is_active', true)
            ->whereNotNull('refresh_token')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '<=', now()->addHours(6));
            })
            ->get();

        if ($integrations->isEmpty()) {
            $this->info('No Shopify tokens require refreshing at this time.');
            return 0;
        }

        $this->info("Found {$integrations->count()} active Shopify store(s) to refresh.");

        foreach ($integrations as $integration) {
            $this->info("Refreshing token for shop: {$integration->shop_url}...");
            $newToken = $shopifyService->refreshAccessToken($integration);

            if ($newToken) {
                $this->info("Successfully refreshed token for: {$integration->shop_url}");
            } else {
                $this->warn("Failed or invalidated token for: {$integration->shop_url}");
            }
        }

        return 0;
    }
}

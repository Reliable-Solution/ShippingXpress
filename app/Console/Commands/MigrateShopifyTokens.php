<?php

namespace App\Console\Commands;

use App\Models\ShopifyIntegration;
use App\Services\ShopifyService;
use Illuminate\Console\Command;

class MigrateShopifyTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shopify:migrate-tokens {--shop= : Migrate a specific shop URL only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate Shopify integrations using legacy permanent offline tokens to expiring tokens';

    /**
     * Execute the console command.
     */
    public function handle(ShopifyService $shopifyService)
    {
        $shop = $this->option('shop');

        $query = ShopifyIntegration::query()
            ->whereNull('refresh_token')
            ->where('is_active', true);

        if ($shop) {
            $query->where('shop_url', $shop);
        }

        $integrations = $query->get();

        if ($integrations->isEmpty()) {
            $this->info('No active Shopify integrations with legacy tokens found.');
            return 0;
        }

        $this->info("Found {$integrations->count()} active legacy integration(s) to migrate.");

        foreach ($integrations as $integration) {
            $this->info("Migrating legacy token for shop: {$integration->shop_url}...");
            $newToken = $shopifyService->migrateLegacyTokenToExpiring($integration);

            if ($newToken) {
                $this->info("Successfully migrated: {$integration->shop_url}");
            } else {
                $this->error("Failed to migrate: {$integration->shop_url}");
            }
        }

        return 0;
    }
}

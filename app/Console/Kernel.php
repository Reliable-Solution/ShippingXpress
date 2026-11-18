<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('demo:cron')->hourly();

        $schedule->command('get:ndr-list')->dailyAt('09:00');
        $schedule->command('get:ndr-list')->dailyAt('17:00');
        
        // Update tracking status every 30 minutes
        $schedule->command('tracking:update-status')
            ->everyThirtyMinutes()
            ->withoutOverlapping();

        // Auto-accept weight discrepancies older than 7 days
        $schedule->command('discrepancy:auto-accept')
            ->daily()
            ->withoutOverlapping();

        // Generate COD Payouts daily
        $schedule->command('payout:generate')
            ->daily()
            ->withoutOverlapping();
        
        // Fetch tracking status every 15 minutes
        $schedule->command('tracking:fetch-status')
            ->everyFifteenMinutes()
            ->withoutOverlapping();
            
        $schedule->command('invoices:generate-monthly')
            ->monthlyOn(1, '01:00')
            ->withoutOverlapping(30);

        // Keep Shopify access tokens continuously refreshed in background
        $schedule->command('shopify:refresh-tokens')
            ->everyTwoHours()
            ->withoutOverlapping();
    }
    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

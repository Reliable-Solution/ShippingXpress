<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Courier;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Log;

class FetchTrackingStatus extends Command
{
    protected $signature = 'tracking:fetch-status';
    protected $description = 'Fetch tracking status from logistics providers using TrackingController';

    public function handle()
    {
        $this->info('Starting tracking status fetch...');

        // Get all active shipped orders (excluding Cancelled: 2, Delivered: 8, RTO Delivered: 13)
        $couriers = Courier::whereIn('courier_status', [0, 1, 3, 4, 5, 6, 7, 9, 10, 11, 12, 14])
            ->whereNotNull('awb_number')
            ->whereNotNull('courier_company')
            ->get();

        $this->info('Found ' . $couriers->count() . ' orders to track');

        $trackingController = new TrackingController();

        foreach ($couriers as $courier) {
            try {
                // Create a fake request object
                $request = new \Illuminate\Http\Request();
                $request->merge(['courier_id' => $courier->id]);

                // Call the controller method
                $response = $trackingController->getTrackingStatus($request);
                $data = json_decode($response->getContent(), true);

                if ($data['status']) {
                    $this->info('Updated order ' . $courier->order_id . ' - Status: ' . $data['courier_status']);
                } else {
                    $this->warn('Failed to update order ' . $courier->order_id . ' - ' . $data['message']);
                }
            } catch (\Exception $e) {
                Log::error('Error fetching tracking for courier ' . $courier->id, [
                    'error' => $e->getMessage()
                ]);
                $this->error('Error for order ' . $courier->order_id . ': ' . $e->getMessage());
            }
        }

        $this->info('Tracking status fetch completed');
    }
}

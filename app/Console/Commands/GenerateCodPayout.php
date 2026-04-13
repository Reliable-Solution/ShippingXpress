<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Courier;
use App\Models\User;
use App\Models\CodPlan;
use App\Models\CodPayout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GenerateCodPayout extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payout:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate COD Payout entries based on vendor plans (T+n)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting COD Payout Generation (Aggregated)...');
        Log::info('COD Payout Generation: START');

        // 1. Fetch delivered/RTO delivered COD orders that are pending remittance
        $couriers = Courier::whereIn('courier_status', [8, 13])
            ->where('payment_method', 'COD')
            ->where('remittances_status', 'Pending')
            ->where('is_deleted', 0)
            ->whereNotNull('courier_status_date')
            ->get();

        if ($couriers->isEmpty()) {
            $this->info('No eligible orders found for payout generation.');
            Log::info('COD Payout Generation: No eligible orders found.');
            return;
        }

        $this->info('Found ' . $couriers->count() . ' pending orders. Processing...');
        Log::info('COD Payout Generation: Found ' . $couriers->count() . ' pending orders.');

        // 2. Group by Vendor and Delivery Date
        $grouped = $couriers->groupBy(function($item) {
            return $item->vendor_id . '|' . Carbon::parse($item->courier_status_date)->toDateString();
        });

        $processedPayouts = 0;

        foreach ($grouped as $key => $orders) {
            [$vendorId, $deliveryDateString] = explode('|', $key);
            $vendor = User::find($vendorId);
            if (!$vendor || !$vendor->plan_id) continue;

            $plan = CodPlan::find($vendor->plan_id);
            if (!$plan) continue;

            // Parse T+n
            $n = 0;
            if (preg_match('/T\+(\d+)/', $plan->plan_name, $matches)) {
                $n = (int)$matches[1];
            }

            $deliveryDate = Carbon::parse($deliveryDateString);
            $payoutDateThreshold = $deliveryDate->addDays($n + 1);

            // Special T+4 settlement logic: Only on Tuesday and Friday, with at least 1 day maturity buffer
            if ($n == 4) {
                $today = Carbon::today();
                if (!$today->isTuesday() && !$today->isFriday()) {
                    continue;
                }
                // Must have matured before today (e.g. if matured on Monday night, can be paid on Tuesday)
                if (!$payoutDateThreshold->startOfDay()->lessThanOrEqualTo(Carbon::yesterday()->startOfDay())) {
                    continue;
                }
            }

            // Check if matured (for standard plans or the T+4 buffer above)
            if (Carbon::now()->greaterThanOrEqualTo($payoutDateThreshold->startOfDay())) {
                try {
                    DB::beginTransaction();

                    $totalAmount = 0;
                    $totalCodUtilize = 0;
                    $orderIds = [];

                    foreach ($orders as $order) {
                        $totalAmount += floatval($order->cod_amt);
                        $totalCodUtilize += floatval($order->cod_utilize ?? 0);
                        $orderIds[] = $order->id;
                    }

                    $codPercentage = floatval($plan->percentage ?? 0);
                    $codCharges = ($totalAmount * $codPercentage) / 100;
                    $gstAmt = $codCharges * 0.18; // 18% GST
                    $netAmount = $totalAmount - $codCharges - $gstAmt - $totalCodUtilize;

                    // Create aggregated payout entry
                    CodPayout::create([
                        'user_id' => $vendor->id,
                        'amount' => $totalAmount,
                        'cod_charges' => $codCharges,
                        'gst_amt' => $gstAmt,
                        'cod_balance_transfer_to_wallet' => $totalCodUtilize,
                        'net_amount' => $netAmount,
                        'status' => 'unpaid',
                        'note' => null,
                        'reference_no' => null,
                        'payment_no' => null,
                        'couriers_ids' => implode(',', $orderIds),
                        'created_at' => Carbon::now(),
                    ]);
                    
                    // Update all couriers in this group
                    Courier::whereIn('id', $orderIds)->update([
                        'remittances_status' => 'Completed',
                        'remittances_payment_date' => Carbon::now()
                    ]);

                    DB::commit();
                    $processedPayouts++;
                    $this->info("Aggregated payout generated for Vendor ID: {$vendorId} (Date: {$deliveryDateString}) - Orders: " . count($orderIds));
                    Log::info("COD Payout Generation: Generated payout for Vendor {$vendorId} ({$deliveryDateString}) - Amount: {$totalAmount}");

                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->error("Failed to process Group {$key}. Error: " . $e->getMessage());
                    Log::error("COD Payout Generation: FAILED for group {$key}. Error: " . $e->getMessage());
                }
            }
        }

        $this->info("Process completed. Total payouts generated: {$processedPayouts}");
        Log::info("COD Payout Generation: COMPLETED. Total generated: {$processedPayouts}");
    }
}

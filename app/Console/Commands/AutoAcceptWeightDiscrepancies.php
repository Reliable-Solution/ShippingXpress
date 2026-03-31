<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WeightDiscrepancies;
use App\Models\User;
use App\Models\Passbook;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AutoAcceptWeightDiscrepancies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'discrepancy:auto-accept';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically accept weight discrepancy tickets after 7 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Auto-Accept process for Weight Discrepancies...');
        
        $sevenDaysAgo = Carbon::now()->subDays(7);
        
        // Find tickets with status 0 (New) created 7+ days ago
        $tickets = WeightDiscrepancies::where('status', 0)
            ->where('created_at', '<=', $sevenDaysAgo)
            ->get();

        if ($tickets->isEmpty()) {
            $this->info('No tickets found targeting auto-acceptance.');
            return;
        }

        $this->info('Found ' . $tickets->count() . ' tickets to process.');

        foreach ($tickets as $ticket) {
            try {
                DB::beginTransaction();

                $vendor = User::find($ticket->user_id);
                if ($vendor) {
                    $charge = floatval($ticket->excess_charge);
                    $oldBalance = floatval($vendor->wallet_balance ?? 0);
                    $newBalance = $oldBalance - $charge;

                    // Update vendor balance
                    $vendor->wallet_balance = $newBalance;
                    $vendor->save();

                    // Create Passbook entry
                    Passbook::create([
                        'user_id' => $vendor->id,
                        'description' => "Auto Accepted: Weight Discrepancy Charges for AWB: " . $ticket->awb_number,
                        'credit' => 0,
                        'debit' => $charge,
                        'balance' => $newBalance,
                    ]);
                    
                    $this->info("Deducted ₹{$charge} from Vendor ID: {$vendor->id} (Balance: ₹{$newBalance})");
                } else {
                    $this->warn("Vendor not found for Ticket ID: {$ticket->id}. Proceeding with status update only.");
                }

                // Update ticket status to 1 (Accepted) with remark
                $ticket->update([
                    'status' => 1,
                    'remark' => 'Auto Accepted',
                ]);

                DB::commit();
                $this->info("Successfully accepted Ticket ID: {$ticket->id} (AWB: {$ticket->awb_number})");

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("Error processing Ticket ID: {$ticket->id}: " . $e->getMessage());
                \Log::error("Auto-Accept Logic Failed for Ticket {$ticket->id}: " . $e->getMessage());
            }
        }

        $this->info('Auto-Accept process completed.');
    }
}

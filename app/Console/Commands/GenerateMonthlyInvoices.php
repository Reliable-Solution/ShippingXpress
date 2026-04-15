<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Courier;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:generate-monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly invoices for all vendors and clean up old invoice data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting monthly invoice generation...');
        
        try {
            
            // Step 1: Delete previous month's invoices (cleanup)
            $this->cleanupOldInvoices(); 
            // Step 2: Generate new invoices for the previous month
            $this->generateInvoices();            

            $this->info('Monthly invoice generation completed successfully!');
            return 0;
            
        } catch (\Exception $e) {
            $this->error('Error generating monthly invoices: ' . $e->getMessage());
            \Log::error('Monthly Invoice Generation Error: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Clean up old invoices - keep only current month's invoices
     */
    private function cleanupOldInvoices()
    {
        $this->info('Cleaning up old invoice data...');
        
        $now = Carbon::now();
        $currentMonth = $now->format('F Y'); // e.g., "March 2026"
        
        // Delete all invoices except current month
        $deletedCount = Invoice::where('invoice_period', '!=', $currentMonth)->delete();
        
        $this->info("Deleted {$deletedCount} old invoice records");
    }

    /**
     * Generate invoices for the previous month
     */
    private function generateInvoices()
    {
        $this->info('Generating invoices for previous month...');
        
        $now = Carbon::now();
        $previousMonth = $now->copy()->subMonth();
        $previousMonthStart = $previousMonth->copy()->startOfMonth();
        $previousMonthEnd = $previousMonth->copy()->endOfMonth()->endOfDay();
        
        $invoicePeriod = $previousMonth->format('F Y'); // e.g., "February 2026"
        $invoiceDate = $now->copy()->startOfMonth()->toDateString();
        
        // Financial year calculation
        $fyStartYear = $now->month >= 4 ? $now->year : $now->year - 1;
        $fyEndYear = $fyStartYear + 1;
        $financialYear = $fyStartYear . '-' . $fyEndYear;
        
        $this->info("Processing period: {$invoicePeriod}");
        $this->info("Financial Year: {$financialYear}");
        
        // Get all active vendors
        $vendors = User::where('type', 1)->get();
        $this->info("Found {$vendors->count()} vendors to process");
        
        $invoicesCreated = 0;
        $vendorsProcessed = 0;
        
        foreach ($vendors as $vendor) {
            $vendorsProcessed++;
            $this->info("Processing vendor {$vendorsProcessed}/{$vendors->count()}: {$vendor->name}");
            
            // Check if invoice already exists for this vendor and period
            $existingInvoice = Invoice::where('user_id', $vendor->id)
                ->where('invoice_period', $invoicePeriod)
                ->first();
            
            if ($existingInvoice) {
                $this->warn("Invoice already exists for {$vendor->name} - {$invoicePeriod}");
                continue;
            }
            
            // Calculate total shipping charges for previous month
            $totalShippingCharges = Courier::where('vendor_id', $vendor->id)
                ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd])
                ->whereIn('courier_status', [8, 13]) // ✅ only delivered/completed statuses
                ->sum('shipping_charges');   

            // Only create invoice if there are charges
            if ($totalShippingCharges > 0) {
                // Generate invoice number
                $invoiceNumber = $this->generateInvoiceNumber($financialYear);
                
                Invoice::create([
                    'user_id' => $vendor->id,
                    'invoice_number' => $invoiceNumber,
                    'invoice_state' => $vendor->state ?? 'N/A',
                    'invoice_date' => $invoiceDate,
                    'invoice_period' => $invoicePeriod,
                    'invoice_amount' => $totalShippingCharges,
                ]);
                
                $invoicesCreated++;
                $this->info("Created invoice {$invoiceNumber} for {$vendor->name} - Amount: ₹{$totalShippingCharges}");
            } else {
                $this->warn("No shipping charges found for {$vendor->name} in {$invoicePeriod}");
            }
        }
        
        $this->info("Invoice generation completed:");
        $this->info("- Vendors processed: {$vendorsProcessed}");
        $this->info("- Invoices created: {$invoicesCreated}");
    }

    /**
     * Generate unique invoice number for the financial year
     */
    private function generateInvoiceNumber($financialYear)
    {
        // Get the last invoice number for this financial year
        $lastInvoice = Invoice::where('invoice_number', 'like', $financialYear . '/%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(invoice_number, '/', -1) AS UNSIGNED) DESC")
            ->first();
        
        $nextNumber = 1;
        if ($lastInvoice) {
            $parts = explode('/', $lastInvoice->invoice_number);
            $nextNumber = (int) end($parts) + 1;
        }
        
        return $financialYear . '/' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }
}
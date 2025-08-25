<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RateCart;

class AddCustomRateCart extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rate-cart:add-custom';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add Custom rate cart to the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Check if Custom rate cart already exists
        $existingCustom = RateCart::where('type', 'custom')->first();
        
        if ($existingCustom) {
            $this->info('Custom rate cart already exists with ID: ' . $existingCustom->id);
            return 0;
        }

        // Create Custom rate cart
        $custom = RateCart::create([
            'name' => 'Custom',
            'type' => 'custom',
            'created_by' => 1
        ]);

        $this->info('Custom rate cart created successfully with ID: ' . $custom->id);
        return 0;
    }
}

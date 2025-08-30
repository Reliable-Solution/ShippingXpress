<?php
use Illuminate\Database\Seeder;
use App\Models\RateCart;
use App\Models\RateCartItem;

class RateCartSeeder extends Seeder
{
    public function run()
    {
        $slabs = [
            ['weight' => 0.5, 'rate' => 60, 'cod_charge' => 60, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 1, 'rate' => 100, 'cod_charge' => 80, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 2, 'rate' => 180, 'cod_charge' => 120, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 3, 'rate' => 250, 'cod_charge' => 150, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 5, 'rate' => 400, 'cod_charge' => 200, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 10, 'rate' => 700, 'cod_charge' => 300, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 15, 'rate' => 1000, 'cod_charge' => 400, 'cod_percent' => 2, 'rto_amount' => 0],
            ['weight' => 20, 'rate' => 1300, 'cod_charge' => 500, 'cod_percent' => 2, 'rto_amount' => 0],
        ];
        $regular = RateCart::create(['name' => 'Regular', 'type' => 'regular', 'created_by' => 1]);
        $flat = RateCart::create(['name' => 'Flat', 'type' => 'flat', 'created_by' => 1]);
        $custom = RateCart::create(['name' => 'Custom', 'type' => 'custom', 'created_by' => 1]);
        
        foreach ($slabs as $slab) {
            RateCartItem::create(array_merge($slab, ['rate_cart_id' => $regular->id]));
            RateCartItem::create(array_merge($slab, ['rate_cart_id' => $flat->id]));
        }
    }
} 
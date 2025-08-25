<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorRateCartAssignment extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'vendor_id',
        'rate_cart_id',
        'is_custom'
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function rateCart()
    {
        return $this->belongsTo(RateCart::class, 'rate_cart_id');
    }
}

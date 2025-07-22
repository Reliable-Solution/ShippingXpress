<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorRateCart extends Model
{
    use HasFactory;
    protected $fillable = ['vendor_id', 'rate_cart_id', 'is_custom'];

    public function rateCart()
    {
        return $this->belongsTo(RateCart::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Courier::class, 'vendor_id');
    }
} 
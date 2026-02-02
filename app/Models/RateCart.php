<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateCart extends Model
{
    use HasFactory;

    protected $table = 'rate_cart';

    protected $fillable = ['name', 'status'];

    public function items()
    {
        return $this->hasMany(RateCartItems::class);
    }

    public function vendorRateCarts()
    {
        return $this->hasMany(VendorRateCart::class);
    }
}

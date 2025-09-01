<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateCart extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'type', 'cod_amount', 'default', 'created_by'];

    public function items()
    {
        return $this->hasMany(RateCartItem::class);
    }

    public function vendorRateCarts()
    {
        return $this->hasMany(VendorRateCart::class);
    }
} 
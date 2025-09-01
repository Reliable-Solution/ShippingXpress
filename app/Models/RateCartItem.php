<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateCartItem extends Model
{
    use HasFactory;
    protected $fillable = ['rate_cart_id', 'weight', 'surface_rate', 'air_rate', 'cod_charge', 'cod_percent', 'rto_amount'];

    public function rateCart()
    {
        return $this->belongsTo(RateCart::class);
    }
} 
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateCartItems extends Model
{
    use HasFactory;

    protected $table = 'rate_cart_item';

    protected $fillable = ['rate_cart_id', 'company_name', 'rate_details', 'cod_disabled', 'rto_disabled'];

    protected $casts = [
        'rate_details' => 'array'
    ];

    public function rateCart()
    {
        return $this->belongsTo(RateCart::class);
    }
}

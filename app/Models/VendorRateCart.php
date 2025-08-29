<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorRateCart extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'vendor_id', 
        'weight', 
        'cod_amount',
        'surface_rate', 
        'air_rate',
        'cod_charge', 
        'cod_percent', 
        'rto_amount'
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
} 
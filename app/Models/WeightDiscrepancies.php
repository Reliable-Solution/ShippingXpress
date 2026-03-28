<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeightDiscrepancies extends Model
{
    use HasFactory;

    protected $table = 'weight_discrepancies';
    protected $fillable = [
        'user_id',
        'awb_number',
        'chargeable_weight',
        'excess_weight',
        'excess_charge',
        'product_images',
        'remark_images',
        'status',
        'remark',
    ];

    protected $casts = [
        'product_images' => 'array',
        'remark_images' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }
}

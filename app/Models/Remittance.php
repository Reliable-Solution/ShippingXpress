<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remittance extends Model
{
    protected $fillable = [
        'order_no',
        'awb',
        'collectable_amount',
        'shipping_charge',
        'date',
        'status'
    ];

    protected $casts = [
        'date' => 'date',
        // 'collectable_amount' => 'decimal:2',
        // 'shipping_charge' => 'decimal:2'
    ];

    public static function rules()
    {
        return [
            'order_no' => 'required',
            'awb' => 'required',
            'collectable_amount' => 'required|numeric|min:0',
            'shipping_charge' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|in:pending,today,done'
        ];
    }

    public function courier()
    {
        return $this->belongsTo(Courier::class, 'awb', 'awb_number');
    }
}
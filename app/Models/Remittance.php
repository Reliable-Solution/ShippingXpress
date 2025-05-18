<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remittance extends Model
{
    protected $fillable = [
        'shipment_id',
        'shipment_date',
        'order_id',
        'order_no',
        'carrier_name',
        'awb',
        'collectable_amount',
        'order_amount',
        'delivery_date',
        'rto_amount',
        'date',
        'status'
    ];

    protected $casts = [
        'shipment_date' => 'date',
        'delivery_date' => 'date',
        'date' => 'date'
    ];

    public static function rules()
    {
        return [
            'shipment_id' => 'required',
            'shipment_date' => 'required|date',
            'order_id' => 'required',
            'order_no' => 'required',
            'carrier_name' => 'required',
            'awb' => 'required',
            'collectable_amount' => 'required|numeric|min:0',
            'order_amount' => 'required|numeric|min:0',
            'delivery_date' => 'nullable|date',
            'rto_amount' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|in:pending,today,done'
        ];
    }

    public function courier()
    {
        return $this->belongsTo(Courier::class, 'awb', 'awb_number');
    }
}
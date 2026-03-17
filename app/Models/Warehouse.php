<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
    protected $table = 'warehouses';

    protected $fillable = [
        'CompanyName',
        'contact_name',
        'contact_number',
        'warehouse_name',
        'address',
        'zip_code',
        'country',
        'state',
        'city',
        'label_logo',
        'label_note',
        'status',
        'is_default',
        'label_settings',
        'logisticsName'
    ];

    protected $casts = [
        'label_settings' => 'array',
        'status'         => 'boolean',
        'is_default'     => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'contact_name');
    }
}

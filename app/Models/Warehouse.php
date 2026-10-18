<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
    protected $table = 'warehouses';

    protected $fillable = [
        'type',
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
        'label_settings'
    ];

    protected $casts = [
        'label_settings' => 'array',
        'status'         => 'boolean',
        'is_default'     => 'boolean',
    ];

    /**
     * Booted method to ensure only one default warehouse per user (contact_name)
     */
    protected static function booted(): void
    {
        static::saving(function ($warehouse) {
            if ($warehouse->is_default) {
                static::where('contact_name', $warehouse->contact_name)
                    ->when($warehouse->id, function ($query) use ($warehouse) {
                        return $query->where('id', '!=', $warehouse->id);
                    })
                    ->update(['is_default' => 0]);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'contact_name');
    }
}

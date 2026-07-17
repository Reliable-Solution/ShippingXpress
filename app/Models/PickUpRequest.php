<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
Use App\Models\User;
Use App\Http\Controllers\Warehouse;

class PickUpRequest extends Model
{
    use HasFactory;

    protected $table = 'pickup_requests';

    protected $fillable = [
        'user_id',
        'shipping_company',
        'warehouse_location',
        'expected_package',
        'pickup_date',
        'pickup_time',
        'status',
        'type',
        'pickup_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warehouses()
    {
        return $this->hasManyThrough(Warehouse::class, User::class, 'id', 'contact_name', 'user_id', 'id');
    }
}

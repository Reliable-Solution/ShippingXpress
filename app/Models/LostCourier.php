<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LostCourier extends Model
{
    use HasFactory;

    protected $table = 'lost_couriers';

    protected $guarded = ['id'];

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }
}

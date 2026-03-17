<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingHistory extends Model
{
    use HasFactory;

    protected $table = 'tracking_histories';

    protected $fillable = [
        'courier_id',
        'old_status',
        'new_status',
        'status_message',
        'tracking_data'
    ];

    protected $casts = [
        'tracking_data' => 'array',
        'old_status' => 'integer',
        'new_status' => 'integer',
    ];

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }
}

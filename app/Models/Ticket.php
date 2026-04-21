<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'awb_number',
        'contact_name',
        'contact_phone',
        'description',
        'status',
        'user_id',
        'description1'
    ];
    
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}

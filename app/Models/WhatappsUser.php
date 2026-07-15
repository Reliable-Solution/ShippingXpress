<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatappsUser extends Model
{
    use HasFactory;

    protected $table = 'whatapps_user';

    protected $fillable = [
        'users_id',
        'notification_list',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}

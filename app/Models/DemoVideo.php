<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemoVideo extends Model
{
    use HasFactory;

    protected $table = 'demo_video';
    protected $fillable = [
        'title',
        'video_url',
        'status',
    ];
}

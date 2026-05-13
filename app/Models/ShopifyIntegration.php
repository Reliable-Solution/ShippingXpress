<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopifyIntegration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_url',
        'api_key',
        'api_secret',
        'access_token',
        'refresh_token',
        'expires_at',
        'scopes',
        'is_active',
        'last_sync_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_sync_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WordPressIntegration extends Model
{
    protected $fillable = [
        'user_id',
        'store_url',
        'consumer_key',
        'consumer_secret',
        'api_version',
        'is_active',
        'last_sync_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_sync_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function webhooks()
    {
        return $this->morphMany(IntegrationWebhook::class, 'integration');
    }
}

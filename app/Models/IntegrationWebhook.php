<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegrationWebhook extends Model
{
    use HasFactory;

    protected $fillable = [
        'integration_id',
        'integration_type',
        'woo_webhook_id',
        'topic',
    ];

    public function integration()
    {
        return $this->morphTo();
    }
}

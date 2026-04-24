<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Whatsappsetting extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'whatsapp_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'api_key',
        'api_url',
        'api_phone_number',
        'is_enabled',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_enabled'  => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * The attributes that should be hidden (sensitive data).
     *
     * @var array<string>
     */
    protected $hidden = [
        'api_key',
    ];

    /**
     * Scope: only enabled WhatsApp settings.
     */
    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', 1);
    }

    /**
     * Get the active/enabled WhatsApp setting (singleton helper).
     */
    public static function getActive(): ?static
    {
        return static::where('is_enabled', 1)->latest()->first();
    }
}
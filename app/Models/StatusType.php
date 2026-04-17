<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusType extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'status_types';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'type',
        'name',
        'message_template',
        'price',
        'is_free',
        'is_enabled',
        'is_recommended',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price'          => 'decimal:2',
        'is_free'        => 'boolean',
        'is_enabled'     => 'boolean',
        'is_recommended' => 'boolean',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    /**
     * Scope: only enabled status types.
     */
    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', 1);
    }

    /**
     * Scope: only free status types.
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', 1);
    }

    /**
     * Scope: only recommended status types.
     */
    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', 1);
    }

    /**
     * Scope: filter by type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
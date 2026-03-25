<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invoices';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'invoice_number',
        'invoice_state',
        'invoice_date',
        'invoice_period',
        'invoice_amount',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'invoice_date'   => 'date',
        'invoice_amount' => 'decimal:2',
    ];

    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────

    /**
     * Get the user that owns this invoice.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────

    /**
     * Scope: filter by invoice state.
     */
    public function scopeByState($query, string $state)
    {
        return $query->where('invoice_state', $state);
    }

    /**
     * Scope: filter by invoice period.
     */
    public function scopeByPeriod($query, string $period)
    {
        return $query->where('invoice_period', $period);
    }

    /**
     * Scope: filter records within a date range.
     */
    public function scopeDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('invoice_date', [$from, $to]);
    }

    // ─────────────────────────────────────────────
    // Accessors
    // ─────────────────────────────────────────────

    /**
     * Get formatted invoice amount with currency symbol.
     */
    public function getFormattedAmountAttribute(): string
    {
        return '₹' . number_format($this->invoice_amount ?? 0, 2);
    }

    /**
     * Get formatted invoice date.
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->invoice_date ? $this->invoice_date->format('d-m-Y') : 'N/A';
    }
}
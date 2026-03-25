<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RechargeHistory extends Model
{
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'recharge_history';
 
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'date',
        'transaction_type',
        'amount',
        'order_id',
        'txn_no',
        'utr_no',
        'payment_mode',
        'payment_company',
        'payment_status',
        'notes',
    ];
 
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date'   => 'date',
        'amount' => 'decimal:2',
    ];
 
    // ─────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────
 
    /**
     * Get the user that owns this recharge history record.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
 
    // ─────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────
 
    /**
     * Scope: filter by payment status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('payment_status', $status);
    }
 
    /**
     * Scope: filter by transaction type.
     */
    public function scopeByTransactionType($query, string $type)
    {
        return $query->where('transaction_type', $type);
    }
 
    /**
     * Scope: filter records within a date range.
     */
    public function scopeDateRange($query, string $from, string $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }
}

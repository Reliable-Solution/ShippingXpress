<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditNote extends Model
{
    use HasFactory;

    protected $table = 'credit_note';

    protected $fillable = [
        'user_id',
        'awb_number',
        'amount',
        'igst',
        'cgst',
        'sgst',
        'net_amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'igst' => 'decimal:2',
        'cgst' => 'decimal:2',
        'sgst' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    /**
     * Get the user (vendor) associated with the credit note
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get formatted AWB numbers as array
     */
    public function getAwbNumbersArrayAttribute()
    {
        return explode(',', $this->awb_number);
    }

    /**
     * Get formatted AWB numbers for display
     */
    public function getFormattedAwbNumbersAttribute()
    {
        return str_replace(',', ', ', $this->awb_number);
    }
}

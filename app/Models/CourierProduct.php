<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierProduct extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $appends = [
        'total', 'name_qty'
    ];

    /**
     * Get the courier that owns the CourierProduct
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }

    public function getNameQtyAttribute()
    {
        return $this->name . ' (' . $this->qty . ')';
    }

    public function getTotalAttribute()
    {
        return (float) $this->qty * (float) $this->amount;
    }
}

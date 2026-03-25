<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passbook extends Model
{
    use HasFactory;

    protected $table = 'passbook';
    
    protected $fillable = [
        'user_id',
        'description',
        'credit',
        'debit',
        'balance',
        'courier_id',
    ];

    protected $casts = [
        'credit'  => 'decimal:2',
        'debit'   => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function courier()
    {
        return $this->belongsTo(Courier::class, 'courier_id');
    }
}

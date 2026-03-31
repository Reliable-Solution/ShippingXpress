<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodPayout extends Model
{
    use HasFactory;

    protected $table = 'cod_payout';
    
    protected $fillable = [
        'user_id',
        'amount',
        'cod_charges',
        'gst_amt',
        'cod_balance_transfer_to_wallet',
        'net_amount',
        'status',
        'note',
        'reference_no',
        'payment_no',
        'couriers_ids',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}


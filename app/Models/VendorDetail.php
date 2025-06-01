<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'bank_name',
        'branch_name',
        'account_type',
        'id_proof_images'
    ];

    protected $casts = [
        'id_proof_images' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

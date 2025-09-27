<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentRequest extends Model
{
    protected $fillable = ['vendor_id', 'amount', 'status', 'remarks', 'proof_image'];

    public function vendor()
    {
        return $this->belongsTo(\App\Models\User::class, 'vendor_id');
    }
}
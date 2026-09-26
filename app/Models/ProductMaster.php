<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMaster extends Model
{
    use HasFactory;
    protected $table = 'product_master';

    protected $fillable = [
        'user_id',
        'courier_id',
        'product_name',
        'product_sku',
        'product_category',
        'product_size',
        'product_color',
        'product_hsn_code',
        'brand_name',
        'product_description',
        'product_image',
        'product_price',
        'product_discount',
        'tax_slab',
        'TaxIncluded',
        'length',
        'width',
        'height',
        'productweight',
        'status',
        'virtual_product',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

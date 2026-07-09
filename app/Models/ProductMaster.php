<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMaster extends Model
{
    use HasFactory;
    protected $table = 'product_master';

    protected $fillable = [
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
        'tax_slab',
        'length',
        'width',
        'height',
        'status',
        'virtual_product',
    ];
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_master', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('product_sku')->unique();        // SKU should be unique
            $table->string('product_category');
            $table->string('product_size');
            $table->string('product_color');
            $table->string('product_hsn_code');
            $table->string('brand_name');
            $table->text('product_description');            // text() for long descriptions
            $table->string('product_image')->nullable();    // nullable in case no image yet
            $table->decimal('product_price', 10, 2);        // decimal for price, not string
            $table->string('tax_slab');                     // lowercase naming convention
            $table->decimal('length', 8, 2)->nullable();    // decimal for dimensions
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->tinyInteger('status')->default(1);       // 0 = inactive, 1 = active
            $table->tinyInteger('virtual_product')->default(0); // 0 = physical, 1 = virtual
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_master');
    }
};

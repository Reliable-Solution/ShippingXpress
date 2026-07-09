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
        Schema::table('product_master', function (Blueprint $table) {
            $table->string('product_category')->nullable()->change();
            $table->string('product_size')->nullable()->change();
            $table->string('product_color')->nullable()->change();
            $table->string('product_hsn_code')->nullable()->change();
            $table->string('brand_name')->nullable()->change();
            $table->text('product_description')->nullable()->change();
            $table->string('product_image')->nullable()->change();
            $table->string('tax_slab')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_master', function (Blueprint $table) {
            $table->string('product_category')->nullable(false)->change();
            $table->string('product_size')->nullable(false)->change();
            $table->string('product_color')->nullable(false)->change();
            $table->string('product_hsn_code')->nullable(false)->change();
            $table->string('brand_name')->nullable(false)->change();
            $table->text('product_description')->nullable(false)->change();
            $table->string('product_image')->nullable(false)->change();
            $table->string('tax_slab')->nullable(false)->change();
        });
    }
};
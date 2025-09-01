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
        Schema::create('vendor_rate_cart_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('rate_cart_id');
            $table->boolean('is_custom')->default(false);
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('rate_cart_id')->references('id')->on('rate_carts')->onDelete('cascade');
            
            // Ensure one assignment per vendor
            $table->unique('vendor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_rate_cart_assignments');
    }
};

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
        Schema::table('vendor_rate_carts', function (Blueprint $table) {
            // Drop existing foreign key constraints
            $table->dropForeign(['rate_cart_id']);
            
            // Drop existing columns
            $table->dropColumn(['rate_cart_id', 'is_custom']);
            
            // Add new columns for storing rate data directly
            $table->decimal('weight', 8, 2)->after('vendor_id');
            $table->decimal('rate', 10, 2)->after('weight');
            $table->decimal('cod_charge', 10, 2)->default(0)->after('rate');
            $table->decimal('cod_percent', 5, 2)->default(0)->after('cod_charge');
            $table->decimal('rto_amount', 10, 2)->default(0)->after('cod_percent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_rate_carts', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['weight', 'rate', 'cod_charge', 'cod_percent', 'rto_amount']);
            
            // Restore original columns
            $table->unsignedBigInteger('rate_cart_id')->after('vendor_id');
            $table->boolean('is_custom')->default(false)->after('rate_cart_id');
            
            // Restore foreign key constraint
            $table->foreign('rate_cart_id')->references('id')->on('rate_carts')->onDelete('cascade');
        });
    }
};

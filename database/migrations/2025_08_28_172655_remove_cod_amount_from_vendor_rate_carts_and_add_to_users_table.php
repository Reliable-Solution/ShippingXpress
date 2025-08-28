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
        // Remove cod_amount from vendor_rate_carts table
        Schema::table('vendor_rate_carts', function (Blueprint $table) {
            $table->dropColumn('cod_amount');
        });

        // Add cod_amount to users table
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('cod_amount', 10, 2)->default(0)->after('mobile_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add cod_amount back to vendor_rate_carts table
        Schema::table('vendor_rate_carts', function (Blueprint $table) {
            $table->decimal('cod_amount', 10, 2)->default(0)->after('weight');
        });

        // Remove cod_amount from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('cod_amount');
        });
    }
};

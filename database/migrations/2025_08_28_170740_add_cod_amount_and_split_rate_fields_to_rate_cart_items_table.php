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
        // Add cod_amount to rate_carts table
        Schema::table('rate_carts', function (Blueprint $table) {
            $table->decimal('cod_amount', 10, 2)->default(0)->after('type');
        });

        // Add new fields to rate_cart_items table
        Schema::table('rate_cart_items', function (Blueprint $table) {
            $table->decimal('cod_amount', 10, 2)->default(0)->after('weight');
            $table->decimal('surface_rate', 10, 2)->default(0)->after('cod_amount');
            $table->decimal('air_rate', 10, 2)->default(0)->after('surface_rate');
            $table->dropColumn('rate'); // Remove the old rate column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove cod_amount from rate_carts table
        Schema::table('rate_carts', function (Blueprint $table) {
            $table->dropColumn('cod_amount');
        });

        // Revert changes to rate_cart_items table
        Schema::table('rate_cart_items', function (Blueprint $table) {
            $table->decimal('rate', 10, 2)->after('weight'); // Add back the old rate column
            $table->dropColumn(['cod_amount', 'surface_rate', 'air_rate']);
        });
    }
};

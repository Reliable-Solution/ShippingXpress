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
            $table->decimal('product_discount', 10, 2)->nullable()->default(0)->after('product_price');
        });

        Schema::table('couriers', function (Blueprint $table) {
            $table->decimal('shopify_shipping_charges', 10, 2)->nullable()->default(0)->after('shipping_charges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_master', function (Blueprint $table) {
            $table->dropColumn('product_discount');
        });

        Schema::table('couriers', function (Blueprint $table) {
            $table->dropColumn('shopify_shipping_charges');
        });
    }
};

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
        Schema::table('courier_products', function (Blueprint $table) {
            $table->decimal('discount_amount', 10, 2)->nullable()->default(0)->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courier_products', function (Blueprint $table) {
            $table->dropColumn('discount_amount');
        });
    }
};

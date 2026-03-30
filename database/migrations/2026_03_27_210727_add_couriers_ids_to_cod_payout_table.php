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
        Schema::table('cod_payout', function (Blueprint $table) {
            $table->longText('couriers_ids')->nullable()->after('net_amount')->comment('Comma-separated list of courier IDs in this payout');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cod_payout', function (Blueprint $table) {
            $table->dropColumn('couriers_ids');
        });
    }
};

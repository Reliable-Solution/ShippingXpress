<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\Calculation\Logical\Boolean;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rate_cart_item', function (Blueprint $table) {
            $table->boolean('cod_disabled')->default(false)->after('rate_details');
            $table->boolean('rto_disabled')->default(false)->after('cod_disabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rate_cart_item', function (Blueprint $table) {
            $table->dropColumn('cod_disabled');
            $table->dropColumn('rto_disabled');
        });
    }
};

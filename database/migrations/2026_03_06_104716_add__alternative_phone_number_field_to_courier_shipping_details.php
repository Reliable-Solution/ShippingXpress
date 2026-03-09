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
        Schema::table('courier_shipping_details', function (Blueprint $table) {
            $table->string('Alternative_phoneno')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courier_shipping_details', function (Blueprint $table) {
            $table->dropColumn('Alternative_phoneNo');
        });
    }
};

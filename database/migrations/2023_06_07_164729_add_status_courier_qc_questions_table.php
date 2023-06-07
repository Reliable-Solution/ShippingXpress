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
        Schema::table('courier_qc_questions', function (Blueprint $table) {
            $table->bigInteger('courier_qc_status')->default(0)->comment('0-yes,1-no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courier_qc_questions', function (Blueprint $table) {
            //
        });
    }
};

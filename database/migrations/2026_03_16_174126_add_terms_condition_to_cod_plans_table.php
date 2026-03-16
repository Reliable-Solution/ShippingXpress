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
        Schema::table('cod_plans', function (Blueprint $table) {
            $table->tinyInteger('terms_condition')->default(0)->after('percentage');
            // 0 = not agreed, 1 = agreed
        });
    }

    public function down(): void
    {
        Schema::table('cod_plans', function (Blueprint $table) {
            $table->dropColumn('terms_condition');
        });
    }
};

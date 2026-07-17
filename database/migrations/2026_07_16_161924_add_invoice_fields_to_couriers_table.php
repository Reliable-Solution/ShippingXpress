<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('couriers', function (Blueprint $table) {
            $table->string('inv_num')->nullable();
            $table->string('inv_amt')->nullable();
            $table->string('box_count')->nullable();
            $table->string('description')->nullable();
            $table->string('waybills')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('couriers', function (Blueprint $table) {
            $table->dropColumn(['inv_num', 'inv_amt', 'box_count', 'description', 'waybills']);
        });
    }
};
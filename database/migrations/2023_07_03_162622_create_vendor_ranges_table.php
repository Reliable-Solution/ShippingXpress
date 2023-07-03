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
        Schema::create('vendor_ranges', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->default(0);
            $table->string('start_range',100)->nullable();
            $table->string('end_range',100)->nullable();
            $table->bigInteger('is_deleted')->default(0)->comment('0-no,1-yes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_ranges');
    }
};

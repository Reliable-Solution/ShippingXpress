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
        Schema::create('lost_couriers', function (Blueprint $table) {
            $table->id();
            //create a foreign key to the couriers table
            $table->foreignId('courier_id')->constrained();
            $table->longText('lost_description')->nullable();
            $table->string('lost_image')->nullable();
            $table->string('lost_amount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lost_couriers');
    }
};

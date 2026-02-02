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
        Schema::create('rate_cart_item', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rate_cart_id');
            $table->string('company_name'); // Xpressbees, Delhivery, etc
            $table->json('rate_details');   // weight-wise pricing
            $table->timestamps();

            $table->foreign('rate_cart_id')
                ->references('id')
                ->on('rate_cart')
                ->onDelete('cascade');

            $table->unique(['rate_cart_id', 'company_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rate_cart_item');
    }
};

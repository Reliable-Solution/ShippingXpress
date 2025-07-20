<?php
// Migration for the rate_cart_items table. This table stores the individual rate rows (weight, rate, etc.) for each rate cart.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('rate_cart_items', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('rate_cart_id'); // Foreign key to rate_carts
            $table->decimal('weight', 8, 2); // Weight slab (e.g., 500GM, 1KG, etc.)
            $table->decimal('rate', 10, 2); // Rate for this weight
            $table->decimal('cod_charge', 10, 2)->default(0); // COD charge for this weight
            $table->decimal('cod_percent', 5, 2)->default(0); // COD % for this weight
            $table->decimal('rto_amount', 10, 2)->default(0); // RTO amount for this weight
            $table->timestamps(); // Created at & updated at
            $table->foreign('rate_cart_id')->references('id')->on('rate_carts')->onDelete('cascade'); // Foreign key constraint
        });
    }

    public function down()
    {
        Schema::dropIfExists('rate_cart_items');
    }
}; 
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
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('courier_category')->default('B2C')->comment('B2C, B2B, etc...');
            $table->string('courier_type')->nullable()->comment('Forward, Reverse, etc...');
            $table->string('payment_method')->nullable()->comment('Cash on Delivery (COD), Prepaid ...');
            $table->string('weight')->default('0')->comment('in grams');
            $table->integer('length')->nullable()->comment('in cm');
            $table->integer('breadth')->nullable()->comment('in cm');
            $table->integer('height')->nullable()->comment('in cm');
            $table->string('volumetric_weight')->nullable()->comment('in grams');
            $table->string('vol_weight')->nullable()->comment('in kg');
            $table->bigInteger('shipping_charges')->default(0);
            $table->bigInteger('cod_charges')->default(0);
            $table->bigInteger('tax_amount')->default(0);
            $table->bigInteger('discount')->default(0);
            $table->tinyInteger('status')->default(0)->comment('0 = Orders, 1 = Shipments ...');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};

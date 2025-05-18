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
        Schema::create('remittances', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_id');
            $table->date('shipment_date');
            $table->string('order_id');
            $table->string('order_no');
            $table->string('carrier_name');
            $table->string('awb');
            $table->bigInteger('collectable_amount');
            $table->bigInteger('order_amount');
            $table->date('delivery_date')->nullable();
            $table->bigInteger('rto_amount')->default(0);
            $table->date('date');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('remittances');
    }
};

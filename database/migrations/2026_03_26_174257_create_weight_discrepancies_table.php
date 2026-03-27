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
        Schema::create('weight_discrepancies', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->string('awb_number'); 
            // Weight Fields
            $table->decimal('chargeable_weight', 8, 2)->comment('Weight charged by courier');
            $table->decimal('excess_weight', 8, 2)->comment('Extra weight difference');
            $table->decimal('excess_charge', 10, 2)->comment('Extra charge for excess weight');

            // Images
            $table->json('product_images')->nullable()->comment('Multiple product images');
            $table->json('remark_images')->nullable()->comment('Multiple remark images');

            // Status & Remark
            $table->tinyInteger('status')->default(0)->comment('0=Pending, 1=Accepted, 2=Rejected');
            $table->text('remark')->nullable()->comment('Admin or user remark');

            $table->timestamps();        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weight_discrepancies');
    }
};

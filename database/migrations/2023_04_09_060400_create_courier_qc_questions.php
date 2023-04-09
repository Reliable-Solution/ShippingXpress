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
        Schema::create('courier_qc_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('courier_id');
            $table->foreign('courier_id')->references('id')->on('couriers')->onDelete('cascade');
            $table->unsignedBigInteger('product_category_id');
            $table->foreign('product_category_id')->references('id')->on('product_categories')->onDelete('cascade');
            $table->enum('used_product', ['YES', 'NO'])->default('NO');
            $table->enum('damaged_product', ['YES', 'NO'])->default('NO');
            $table->enum('match_brand_name', ['YES', 'NO'])->default('NO');
            $table->enum('match_product_size', ['YES', 'NO'])->default('NO');
            $table->enum('match_product_color', ['YES', 'NO'])->default('NO');
            $table->string('image1', 255)->nullable();
            $table->string('image2', 255)->nullable();
            $table->string('image3', 255)->nullable();
            $table->string('image4', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courier_qc_questions');
    }
};
<?php
// Migration for the rate_carts table. This table stores different rate cart templates (e.g., Regular, Flat, Custom, or any future types) for vendors.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('rate_carts', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Name of the rate cart (e.g., Regular, Flat, Custom, etc.)
            $table->string('type'); // Type/category of the rate cart (flexible for future types)
            $table->unsignedBigInteger('created_by')->nullable(); // User who created the rate cart (nullable)
            $table->timestamps(); // Created at & updated at
        });
    }

    public function down()
    {
        Schema::dropIfExists('rate_carts');
    }
}; 
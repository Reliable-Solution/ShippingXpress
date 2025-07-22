<?php
// Migration for the vendor_rate_carts table. This table links vendors to their assigned rate cart (or custom cart).
// NOTE: If this migration has already been run, create a new migration to drop and re-add the vendor_id foreign key constraint to reference the users table instead of couriers.
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('vendor_rate_carts', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('vendor_id'); // Foreign key to couriers (vendors)
            $table->unsignedBigInteger('rate_cart_id'); // Foreign key to rate_carts
            $table->boolean('is_custom')->default(false); // True if this is a custom rate cart for the vendor
            $table->timestamps(); // Created at & updated at
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade'); // Foreign key constraint
            $table->foreign('rate_cart_id')->references('id')->on('rate_carts')->onDelete('cascade'); // Foreign key constraint
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendor_rate_carts');
    }
}; 
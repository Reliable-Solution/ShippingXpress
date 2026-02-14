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
        Schema::create('pickup_requests', function (Blueprint $table) {
            $table->id();

            // 🔗 User who created pickup request
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Pickup details
            $table->string('shipping_company');
            $table->string('warehouse_location');
            $table->integer('expected_package')->default(0);

            $table->date('pickup_date');
            $table->time('pickup_time');

            // Status
            $table->enum('status', ['open', 'closed'])
                  ->default('open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_requests');
    }
};

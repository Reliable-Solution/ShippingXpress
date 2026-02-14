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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();

            // Basic details
            $table->string('CompanyName');
            $table->string('contact_name')->nullable();
            $table->string('contact_number', 20)->nullable();
            $table->string('warehouse_name');

            // Address
            $table->text('address')->nullable();
            $table->string('zip_code', 10)->nullable();
            $table->string('country')->default('India');
            $table->string('state')->nullable();
            $table->string('city')->nullable();

            // Label info
            $table->string('label_logo')->nullable();
            $table->string('label_note')->nullable();

            // Status
            $table->boolean('status')->default(1); // 1 = Active, 0 = Inactive
            $table->boolean('is_default')->default(0);

            // ✅ JSON column for checkbox selections
            $table->json('label_settings')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};

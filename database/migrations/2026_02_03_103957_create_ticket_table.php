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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Ticket details
            $table->string('awb_number')->index();
            $table->string('contact_name');
            $table->string('contact_phone', 20);
            $table->text('description')->nullable();

            // Ticket status
            $table->enum('status', ['open', 'resolved', 'closed'])
                  ->default('open');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('client_code_sequences', function (Blueprint $table) {
            $table->string('prefix', 10)->primary(); // prefix as primary key
            $table->unsignedBigInteger('last_number')->default(0);
            // No $table->id() and no timestamps needed
        });

        DB::table('client_code_sequences')->insert([
            'prefix'      => 'SX',
            'last_number' => 0
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_code_sequences');
    }
};

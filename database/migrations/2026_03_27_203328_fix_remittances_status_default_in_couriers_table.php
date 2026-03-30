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
        DB::statement("ALTER TABLE couriers MODIFY remittances_status ENUM('Pending', 'Completed') DEFAULT 'Pending'");
        
        DB::table('couriers')->where('remittances_status', '0')->orWhereNull('remittances_status')->update([
            'remittances_status' => 'Pending'
        ]);
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('couriers', function (Blueprint $table) {
            //
        });
    }
};

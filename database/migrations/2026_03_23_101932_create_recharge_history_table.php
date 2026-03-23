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
        Schema::create('recharge_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->string('transaction_type');
            $table->decimal('amount', 10, 2);
            $table->string('order_id')->nullable();
            $table->string('txn_no')->nullable();
            $table->string('utr_no')->nullable();
            $table->string('payment_mode');
            $table->string('payment_company');
            $table->string('payment_status');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recharge_history');
    }
};

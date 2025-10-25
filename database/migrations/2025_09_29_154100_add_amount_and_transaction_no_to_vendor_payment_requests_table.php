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
        Schema::table('vendor_payment_requests', function (Blueprint $table) {
            $table->decimal('pay_amount', 12, 2)->nullable()->after('remarks');
            $table->string('transaction_no', 100)->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_payment_requests', function (Blueprint $table) {
            $table->dropColumn(['pay_amount', 'transaction_no']);
        });
    }
};

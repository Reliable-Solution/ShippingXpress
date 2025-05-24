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
        Schema::table('remittances', function (Blueprint $table) {
            // Drop old columns if they exist
            $columns = [
                'shipment_id',
                'shipment_date',
                'order_id',
                'carrier_name',
                'order_amount',
                'delivery_date',
                'rto_amount'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('remittances', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('remittances', function (Blueprint $table) {
            // Add back old columns
            $table->string('shipment_id')->after('id');
            $table->date('shipment_date')->after('shipment_id');
            $table->string('order_id')->after('shipment_date');
            $table->string('carrier_name')->after('order_no');
            $table->decimal('order_amount', 10, 2)->after('collectable_amount');
            $table->date('delivery_date')->nullable()->after('order_amount');
            $table->decimal('rto_amount', 10, 2)->nullable()->after('delivery_date');
        });
    }
};

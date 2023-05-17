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
        Schema::table('couriers', function (Blueprint $table) {
            $table->bigInteger('courier_status')->default(0)->comment('0-Pending,1-shipment create,2-cancel,3-ready for shipment,4- PickDone,5- InTransit,6 -Reached at Destination ,7- Out for Delivery,8- Delivered');
        });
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

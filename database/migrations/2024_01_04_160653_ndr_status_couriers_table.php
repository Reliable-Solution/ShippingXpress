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
            $table->bigInteger('ndr_status')->default(0)->comment('0-No Ndr,1-Action Required,2-Action Requested,3-Delivered,4-Rto');
            $table->timestamp('ndr_date')->nullable();
            $table->string('ndr_request_id',20)->nullable();
            $table->string('ndr_type',20)->nullable()->comment('RTO,EDIT_DETAILS,RE-ATTEMPT');
            $table->string('ndr_reason',1000)->nullable();
            $table->bigInteger('ndr_count')->default(0);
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

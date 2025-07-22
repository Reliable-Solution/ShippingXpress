<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('vendor_rate_carts', function (Blueprint $table) {
            // Drop the old foreign key if it exists
            try {
                $table->dropForeign(['vendor_id']);
            } catch (\Exception $e) {}
            // Add the new foreign key
            $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('vendor_rate_carts', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
            $table->foreign('vendor_id')->references('id')->on('couriers')->onDelete('cascade');
        });
    }
}; 
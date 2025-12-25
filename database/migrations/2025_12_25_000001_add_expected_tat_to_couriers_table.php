<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('couriers', 'expected_tat')) {
            Schema::table('couriers', function (Blueprint $table) {
                $table->date('expected_tat')->nullable()->comment('Expected TAT from Delhivery')->after('shipping_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('couriers', 'expected_tat')) {
            Schema::table('couriers', function (Blueprint $table) {
                $table->dropColumn('expected_tat');
            });
        }
    }
};

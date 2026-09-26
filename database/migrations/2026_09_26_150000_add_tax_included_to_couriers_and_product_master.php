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
        if (Schema::hasTable('couriers') && !Schema::hasColumn('couriers', 'TaxIncluded')) {
            Schema::table('couriers', function (Blueprint $table) {
                $table->tinyInteger('TaxIncluded')->default(0)->after('tax_amount')->comment('0 = Tax Excluded, 1 = Tax Included');
            });
        }

        if (Schema::hasTable('product_master') && !Schema::hasColumn('product_master', 'TaxIncluded')) {
            Schema::table('product_master', function (Blueprint $table) {
                $table->tinyInteger('TaxIncluded')->default(0)->after('tax_slab')->comment('0 = Tax Excluded, 1 = Tax Included');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('couriers') && Schema::hasColumn('couriers', 'TaxIncluded')) {
            Schema::table('couriers', function (Blueprint $table) {
                $table->dropColumn('TaxIncluded');
            });
        }

        if (Schema::hasTable('product_master') && Schema::hasColumn('product_master', 'TaxIncluded')) {
            Schema::table('product_master', function (Blueprint $table) {
                $table->dropColumn('TaxIncluded');
            });
        }
    }
};

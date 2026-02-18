<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('courier_qc_questions', function (Blueprint $table) {
            $table->unsignedBigInteger('product_category_id')
                  ->nullable()
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('courier_qc_questions', function (Blueprint $table) {
            $table->unsignedBigInteger('product_category_id')
                  ->nullable(false)
                  ->change();
        });
    }};

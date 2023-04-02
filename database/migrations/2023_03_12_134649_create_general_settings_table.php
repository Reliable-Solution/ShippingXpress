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
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 100)->nullable();
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('company_mobile_no', 40)->nullable();
            $table->string('company_email', 40)->nullable();
            $table->string('company_gst_no', 40)->nullable();
            $table->string('company_logo', 40)->nullable();
            $table->string('company_address', 40)->nullable();
            $table->string('cur_sym', 40)->nullable()->comment('Currency Symbol');
            $table->text('sys_version')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};

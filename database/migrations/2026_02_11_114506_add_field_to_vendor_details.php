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
        Schema::table('vendor_details', function (Blueprint $table) {

            $table->string('pancard_no')->nullable()->after('id_proof_images');
            $table->string('pancard_img')->nullable()->after("pancard_no");
            $table->boolean('pancard_verify')->nullable()->after("pancard_img");

            $table->string('Aadhar_no')->nullable()->after("pancard_verify");
            $table->string('Aadhar_front_img')->nullable()->after("Aadhar_no");
            $table->string('Aadhar_back_img')->nullable()->after("Aadhar_front_img");
            $table->boolean('Aadhar_verify')->nullable()->after("Aadhar_back_img");

            $table->string('gst_no')->nullable()->after("Aadhar_verify");
            $table->string('gst_img')->nullable()->after("gst_no");
            $table->boolean('gst_verify')->nullable()->after("gst_img");
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_details', function (Blueprint $table) {
            $table->dropColumn([
                'pancard_no',
                'pancard_img',
                'pancard_verify',
                'adhar_no',
                'adhar_front_img',
                'adhar_back_img',
                'adhar_verify',
                'gst_no',
                'gst_img',
                'gst_verify',
            ]);
        });
    }
};

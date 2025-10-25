<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProofImageToVendorPaymentRequestsTable extends Migration
{
    public function up()
    {
        Schema::table('vendor_payment_requests', function (Blueprint $table) {
            $table->string('proof_image')->nullable()->after('remarks');
        });
    }

    public function down()
    {
        Schema::table('vendor_payment_requests', function (Blueprint $table) {
            $table->dropColumn('proof_image');
        });
    }
}
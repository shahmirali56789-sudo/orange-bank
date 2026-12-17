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
    Schema::table('users', function (Blueprint $table) {
        // KYC Status: pending, approved, rejected
        $table->enum('kyc_status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_active');
        
        // CNIC Images ka path save karne ke liye
        $table->string('cnic_front_image')->nullable()->after('kyc_status');
        $table->string('cnic_back_image')->nullable()->after('cnic_front_image');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['kyc_status', 'cnic_front_image', 'cnic_back_image']);
    });
}
};

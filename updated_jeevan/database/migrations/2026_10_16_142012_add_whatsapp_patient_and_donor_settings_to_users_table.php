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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('wa_bgv_msg')->default(false)->after('wa_patient_invoice_msg');
            $table->boolean('wa_blood_issue_msg')->default(false)->after('wa_bgv_msg');
            $table->boolean('wa_eligible_donor_msg')->default(false)->after('wa_blood_issue_msg');
            $table->boolean('wa_thankyou_test_cert_msg')->default(false)->after('wa_thankyou_msg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'wa_bgv_msg',
                'wa_blood_issue_msg',
                'wa_eligible_donor_msg',
                'wa_thankyou_test_cert_msg'
            ]);
        });
    }
};

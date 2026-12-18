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
            $table->boolean('wa_custom_msg')->default(true);
            $table->boolean('wa_thankyou_msg')->default(false);
            $table->boolean('wa_validate_msg')->default(false);
            $table->boolean('wa_birthday_msg')->default(false);
            $table->boolean('wa_patient_invoice_msg')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'wa_custom_msg',
                'wa_thankyou_msg',
                'wa_validate_msg',
                'wa_birthday_msg',
                'wa_patient_invoice_msg'
            ]);
        });
    }
};

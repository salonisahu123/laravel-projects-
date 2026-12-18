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
            $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
            
            // Business Bank Details
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_ifsc')->nullable();
            $table->string('bank_account_no')->nullable();
            $table->string('corporate_id')->nullable();

            // Statutory Information
            $table->string('pan')->nullable();
            $table->string('tan')->nullable();
            $table->string('gstin')->nullable();
            $table->string('esi_registration')->nullable();
            $table->string('pf_registration')->nullable();
            $table->string('shop_act_registration')->nullable();
            $table->string('labour_act_registration')->nullable();

            // Employee Lifecycle Options
            $table->integer('default_probation_period')->nullable()->default(90);
            $table->integer('default_notice_period')->nullable()->default(30);
            $table->boolean('auto_confirm')->default(0);
            $table->boolean('notify_employee')->default(0);
            $table->boolean('notify_manager')->default(0);
            $table->string('confirmation_letter_template')->nullable();

            // Employee Additional Info
            $table->json('additional_info_fields')->nullable();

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

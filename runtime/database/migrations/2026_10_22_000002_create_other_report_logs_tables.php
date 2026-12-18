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
        if (!Schema::hasTable('system_email_logs')) {
            Schema::create('system_email_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->string('recipient_email');
                $table->string('recipient_name')->nullable();
                $table->string('subject');
                $table->string('template_category')->default('General'); // Payroll / Payslip, Tax / Form 16, Performance Appraisal, Attendance & Leave, System Alert, Onboarding
                $table->string('status')->default('Delivered'); // Delivered, Sent, Opened, Failed
                $table->string('sent_by')->default('System Automations');
                $table->dateTime('sent_at');
                $table->text('response_details')->nullable();
                $table->text('body_preview')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('system_notification_logs')) {
            Schema::create('system_notification_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->string('title');
                $table->text('message');
                $table->string('channel')->default('Mobile App Push'); // Mobile App Push, In-App Alert, SMS Broadcast, WhatsApp
                $table->string('target_audience')->default('All Employees');
                $table->integer('recipient_count')->default(1);
                $table->string('status')->default('Delivered'); // Delivered, Sent, Scheduled, Failed
                $table->string('sent_by')->default('HR Department');
                $table->dateTime('sent_at');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_notification_logs');
        Schema::dropIfExists('system_email_logs');
    }
};

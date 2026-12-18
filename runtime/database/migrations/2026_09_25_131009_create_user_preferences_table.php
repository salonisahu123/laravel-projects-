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
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->boolean('email_alerts')->default(true);
            $table->boolean('sms_alerts')->default(true);
            $table->boolean('browser_push_alerts')->default(false);
            $table->boolean('daily_attendance_summary')->default(true);
            $table->boolean('onboarding_updates')->default(true);
            $table->boolean('employee_confirmation_reminders')->default(true);
            $table->boolean('flight_risk_changes')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};

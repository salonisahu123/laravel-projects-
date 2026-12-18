<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ess_approval_settings')) {
            Schema::create('ess_approval_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->nullable()->index();
                $table->string('leave_approval_type')->default('send_to_both_anyone');
                $table->string('missed_punch_approver')->default('reporting_manager');
                $table->integer('missed_punch_past_days')->default(30);
                $table->integer('time_relaxation_requests_limit')->default(3);
                $table->integer('time_relaxation_hours_limit')->default(10);
                $table->json('request_approval_settings')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ess_approval_settings');
    }
};

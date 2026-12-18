<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_encashments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->index();
            $table->unsignedBigInteger('employee_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('leave_type_id')->index();
            $table->integer('period_month');
            $table->integer('period_year');
            $table->decimal('leave_balance', 8, 2)->default(0);
            $table->decimal('daily_salary', 10, 2)->default(0);
            $table->decimal('encashment_days', 8, 2)->default(0);
            $table->decimal('encashment_amount', 12, 2)->default(0);
            $table->string('status', 50)->default('Processed');
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'employee_id', 'leave_type_id', 'period_month', 'period_year'], 'unique_encashment_record');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_encashments');
    }
};

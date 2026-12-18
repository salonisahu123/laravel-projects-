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
        Schema::create('employee_salary_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('salary_deduction_id')->nullable()->constrained('salary_deductions')->cascadeOnDelete();
            $table->string('deduction_component')->nullable();
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->date('effective_from')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'salary_deduction_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salary_deductions');
    }
};

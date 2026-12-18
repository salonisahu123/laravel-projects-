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
        if (!Schema::hasTable('performance_appraisal_periods')) {
            Schema::create('performance_appraisal_periods', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->string('period_name');
                $table->string('financial_year')->default('2025-26');
                $table->date('start_date');
                $table->date('end_date');
                $table->string('status')->default('active'); // active, completed, draft
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('performance_goals')) {
            Schema::create('performance_goals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->string('title');
                $table->string('category')->default('General'); // Sales & Revenue, Customer Service, Operations, Quality & Compliance, Learning & Leadership
                $table->text('description')->nullable();
                $table->integer('weightage')->default(20);
                $table->string('target')->nullable();
                $table->string('unit')->nullable(); // %, Score, Units, Rating
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('employee_performance_reviews')) {
            Schema::create('employee_performance_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('appraisal_period_id')->nullable()->index();
                $table->unsignedBigInteger('reviewer_id')->nullable()->index();
                $table->decimal('self_rating', 4, 2)->default(0.00);
                $table->decimal('manager_rating', 4, 2)->default(0.00);
                $table->decimal('final_score', 5, 2)->default(0.00);
                $table->string('rating_band')->nullable(); // A+ - Outstanding, A - Exceeds Expectations, B - Meets Expectations, C - Needs Improvement
                $table->string('recommendation')->nullable(); // Increment %, Promotion, Training
                $table->string('status')->default('Completed'); // Draft, Submitted, In Review, Completed, Approved
                $table->date('review_date')->nullable();
                $table->text('remarks')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('employee_goal_scores')) {
            Schema::create('employee_goal_scores', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->unsignedBigInteger('performance_review_id')->nullable()->index();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('goal_id')->nullable()->index();
                $table->string('goal_title');
                $table->string('category')->default('General');
                $table->integer('weightage')->default(20);
                $table->string('target')->nullable();
                $table->string('achieved')->nullable();
                $table->decimal('score', 5, 2)->default(0.00);
                $table->decimal('weighted_score', 5, 2)->default(0.00);
                $table->string('achievement_level')->nullable(); // Exceeded, Met, Partially Met, Below Target
                $table->text('reviewer_feedback')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_goal_scores');
        Schema::dropIfExists('employee_performance_reviews');
        Schema::dropIfExists('performance_goals');
        Schema::dropIfExists('performance_appraisal_periods');
    }
};

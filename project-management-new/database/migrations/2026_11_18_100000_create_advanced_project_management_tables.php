<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add project_category to projects table
        if (Schema::hasTable('projects') && !Schema::hasColumn('projects', 'project_category')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('project_category', 50)->default('other')->after('project_type');
            });
        }

        // 2. Add source linkage columns to tasks table for automatic two-way sync
        if (Schema::hasTable('tasks')) {
            Schema::table('tasks', function (Blueprint $table) {
                if (!Schema::hasColumn('tasks', 'source_type')) {
                    $table->string('source_type', 50)->nullable()->after('project_id');
                }
                if (!Schema::hasColumn('tasks', 'source_id')) {
                    $table->unsignedBigInteger('source_id')->nullable()->after('source_type');
                }
            });
        }

        // 3. Digital Marketing Plans (Monthly / Weekly Targets)
        if (!Schema::hasTable('project_dm_plans')) {
            Schema::create('project_dm_plans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('plan_period_type', 20)->default('monthly'); // monthly, weekly
                $table->string('period_label', 120); // e.g., Nov 2026 / Week 1
                $table->date('start_date');
                $table->date('end_date');
                $table->integer('target_videos')->default(0);
                $table->integer('target_posters')->default(0);
                $table->integer('target_reels')->default(0);
                $table->integer('target_other')->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 4. Unified Project Deliverables (Digital Marketing Videos/Posters, HR Tasks, Other Items)
        if (!Schema::hasTable('project_deliverables')) {
            Schema::create('project_deliverables', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('plan_id')->nullable()->index();
                $table->unsignedBigInteger('task_id')->nullable()->index();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('category', 50)->default('poster'); // video, poster, reel, story, blog, recruitment, onboarding, payroll, policy, training, general
                $table->string('title');
                $table->text('description')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable()->index();
                $table->date('assigned_date')->nullable();
                $table->date('deadline')->nullable();
                $table->string('status', 30)->default('pending'); // pending, in_progress, submitted, approved, rejected, completed
                $table->string('client_status', 30)->default('pending'); // pending, approved, rejected
                $table->integer('rejection_count')->default(0);
                $table->text('rejection_reason')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->string('uploaded_file', 500)->nullable();
                $table->string('uploaded_link', 500)->nullable();
                $table->unsignedBigInteger('uploaded_by')->nullable();
                $table->timestamp('uploaded_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        // 5. Deliverable Revision / Rejection / Upload History
        if (!Schema::hasTable('project_deliverable_revisions')) {
            Schema::create('project_deliverable_revisions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('deliverable_id')->index();
                $table->unsignedBigInteger('action_by')->nullable();
                $table->string('action_type', 30); // uploaded, approved, rejected, status_change, assigned
                $table->string('file_path', 500)->nullable();
                $table->string('link_url', 500)->nullable();
                $table->text('remarks')->nullable();
                $table->timestamps();
            });
        }

        // 6. Development Project Planning (Module-wise Functionalities)
        if (!Schema::hasTable('project_dev_modules')) {
            Schema::create('project_dev_modules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('task_id')->nullable()->index();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('module_name');
                $table->string('functionality_title');
                $table->text('description')->nullable();
                $table->string('priority', 20)->default('medium'); // low, medium, high, critical
                $table->unsignedBigInteger('assigned_to')->nullable()->index();
                $table->date('start_date')->nullable();
                $table->date('deadline')->nullable();
                $table->string('status', 30)->default('pending'); // pending, in_progress, testing, completed, blocked
                $table->integer('progress_percent')->default(0);
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        // 7. Development Module-wise Test Cases
        if (!Schema::hasTable('project_test_cases')) {
            Schema::create('project_test_cases', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('module_id')->nullable()->index();
                $table->unsignedBigInteger('task_id')->nullable()->index();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->string('test_case_code', 50)->nullable();
                $table->string('title');
                $table->text('preconditions')->nullable();
                $table->text('test_steps')->nullable();
                $table->text('expected_result')->nullable();
                $table->text('actual_result')->nullable();
                $table->string('status', 30)->default('pending'); // pending, passed, failed, blocked
                $table->unsignedBigInteger('tested_by')->nullable();
                $table->timestamp('tested_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_test_cases');
        Schema::dropIfExists('project_dev_modules');
        Schema::dropIfExists('project_deliverable_revisions');
        Schema::dropIfExists('project_deliverables');
        Schema::dropIfExists('project_dm_plans');

        if (Schema::hasTable('tasks')) {
            Schema::table('tasks', function (Blueprint $table) {
                if (Schema::hasColumn('tasks', 'source_id')) {
                    $table->dropColumn('source_id');
                }
                if (Schema::hasColumn('tasks', 'source_type')) {
                    $table->dropColumn('source_type');
                }
            });
        }

        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'project_category')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('project_category');
            });
        }
    }
};

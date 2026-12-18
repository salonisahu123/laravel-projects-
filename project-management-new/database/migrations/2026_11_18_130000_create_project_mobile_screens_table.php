<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects') && !Schema::hasColumn('projects', 'development_type')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('development_type', 30)->nullable()->after('project_category');
            });
        }

        if (!Schema::hasTable('project_mobile_screens')) {
            Schema::create('project_mobile_screens', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('module_id')->nullable()->index();
                $table->unsignedBigInteger('app_task_id')->nullable()->index();
                $table->unsignedBigInteger('api_task_id')->nullable()->index();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->unsignedBigInteger('company_id')->nullable();

                $table->string('screen_code', 30)->nullable();
                $table->string('screen_name');
                $table->string('platform', 30)->default('both'); // android, ios, both
                $table->text('functionality')->nullable();
                $table->string('design_link', 500)->nullable();

                $table->string('api_method', 20)->nullable(); // GET, POST, PUT, DELETE, MULTIPLE
                $table->string('api_endpoint', 255)->nullable();
                $table->text('required_apis')->nullable();
                $table->string('api_status', 30)->default('pending'); // pending, in_progress, ready, integrated

                $table->unsignedBigInteger('app_assigned_to')->nullable()->index();
                $table->date('app_deadline')->nullable();
                $table->unsignedBigInteger('api_assigned_to')->nullable()->index();
                $table->date('api_deadline')->nullable();

                $table->string('screen_status', 30)->default('pending'); // pending, ui_in_progress, api_integration, testing, completed
                $table->string('priority', 20)->default('medium'); // low, medium, high, critical
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_mobile_screens');

        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'development_type')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('development_type');
            });
        }
    }
};

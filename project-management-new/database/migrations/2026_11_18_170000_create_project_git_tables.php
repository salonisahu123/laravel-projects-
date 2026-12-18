<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'git_repo_url')) {
                $table->string('git_repo_url', 500)->nullable()->after('development_type');
            }
            if (!Schema::hasColumn('projects', 'git_mobile_repo_url')) {
                $table->string('git_mobile_repo_url', 500)->nullable()->after('git_repo_url');
            }
            if (!Schema::hasColumn('projects', 'git_extra_repos')) {
                $table->json('git_extra_repos')->nullable()->after('git_mobile_repo_url');
            }
        });

        if (!Schema::hasTable('project_git_logs')) {
            Schema::create('project_git_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('pushed_by')->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('repo_target', 40)->default('web'); // web, mobile, api, other
                $table->string('repo_url', 500)->nullable();
                $table->string('branch_name', 120)->default('main');
                $table->string('commit_hash', 120)->nullable();
                $table->timestamp('pushed_at')->nullable();
                $table->string('push_title', 255);
                $table->text('push_details');
                $table->text('files_changed')->nullable();
                $table->string('attachment', 500)->nullable();
                $table->string('attachment_name', 255)->nullable();
                $table->timestamps();

                $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_git_logs');

        Schema::table('projects', function (Blueprint $table) {
            foreach (['git_extra_repos', 'git_mobile_repo_url', 'git_repo_url'] as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

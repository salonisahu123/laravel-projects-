<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Social Media Accounts / Handles Directory per Project
        if (!Schema::hasTable('project_social_accounts')) {
            Schema::create('project_social_accounts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->string('platform', 40)->default('instagram'); // instagram, facebook, youtube, linkedin, twitter, gmb, other
                $table->string('page_name', 150);
                $table->string('handle', 100)->nullable(); // e.g. @rabsa_official
                $table->string('page_url', 500)->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable()->index(); // Social media manager user_id
                $table->integer('starting_followers')->default(0);
                $table->integer('current_followers')->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 2. Daily Social Page Growth & Performance Logs
        if (!Schema::hasTable('project_social_page_logs')) {
            Schema::create('project_social_page_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('social_account_id')->index();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->date('log_date')->index();
                $table->integer('followers_count')->default(0);
                $table->integer('net_followers_change')->default(0);
                $table->integer('profile_visits')->default(0);
                $table->integer('impressions_reach')->default(0);
                $table->integer('posts_count')->default(0);
                $table->string('performance_status', 30)->default('good'); // good, steady, needs_boost
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 3. Extend project_deliverables with live publishing & metrics tracking
        if (Schema::hasTable('project_deliverables')) {
            Schema::table('project_deliverables', function (Blueprint $table) {
                if (!Schema::hasColumn('project_deliverables', 'live_post_url')) {
                    $table->string('live_post_url', 500)->nullable()->after('uploaded_link');
                }
                if (!Schema::hasColumn('project_deliverables', 'published_at')) {
                    $table->timestamp('published_at')->nullable()->after('completed_at');
                }
                if (!Schema::hasColumn('project_deliverables', 'views_count')) {
                    $table->integer('views_count')->default(0)->after('published_at');
                }
                if (!Schema::hasColumn('project_deliverables', 'likes_count')) {
                    $table->integer('likes_count')->default(0)->after('views_count');
                }
                if (!Schema::hasColumn('project_deliverables', 'comments_count')) {
                    $table->integer('comments_count')->default(0)->after('likes_count');
                }
                if (!Schema::hasColumn('project_deliverables', 'shares_count')) {
                    $table->integer('shares_count')->default(0)->after('comments_count');
                }
                if (!Schema::hasColumn('project_deliverables', 'reach_count')) {
                    $table->integer('reach_count')->default(0)->after('shares_count');
                }
                if (!Schema::hasColumn('project_deliverables', 'engagement_rate')) {
                    $table->decimal('engagement_rate', 5, 2)->default(0)->after('reach_count');
                }
                if (!Schema::hasColumn('project_deliverables', 'metrics_updated_at')) {
                    $table->timestamp('metrics_updated_at')->nullable()->after('engagement_rate');
                }
            });
        }

        // 4. Daily Post-Level Insights History for Deliverables
        if (!Schema::hasTable('project_post_insights')) {
            Schema::create('project_post_insights', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('deliverable_id')->index();
                $table->unsignedBigInteger('project_id')->index();
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('auth_id')->nullable();
                $table->date('log_date')->index();
                $table->integer('views_count')->default(0);
                $table->integer('likes_count')->default(0);
                $table->integer('comments_count')->default(0);
                $table->integer('shares_count')->default(0);
                $table->integer('reach_count')->default(0);
                $table->decimal('engagement_rate', 5, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_post_insights');
        Schema::dropIfExists('project_social_page_logs');
        Schema::dropIfExists('project_social_accounts');

        if (Schema::hasTable('project_deliverables')) {
            Schema::table('project_deliverables', function (Blueprint $table) {
                $cols = [
                    'live_post_url', 'published_at', 'views_count', 'likes_count',
                    'comments_count', 'shares_count', 'reach_count', 'engagement_rate', 'metrics_updated_at'
                ];
                foreach ($cols as $c) {
                    if (Schema::hasColumn('project_deliverables', $c)) {
                        $table->dropColumn($c);
                    }
                }
            });
        }
    }
};

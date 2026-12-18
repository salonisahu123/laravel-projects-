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
        Schema::table('job_seekers', function (Blueprint $table) {
            // Step 1: Basics
            if (!Schema::hasColumn('job_seekers', 'current_city')) {
                $table->string('current_city', 150)->nullable()->after('current_designation');
            }
            if (!Schema::hasColumn('job_seekers', 'department')) {
                $table->string('department', 150)->nullable()->after('current_city');
            }
            if (!Schema::hasColumn('job_seekers', 'notice_period')) {
                $table->string('notice_period', 50)->nullable()->after('preferred_location');
            }
            if (!Schema::hasColumn('job_seekers', 'compensation_expectation')) {
                $table->string('compensation_expectation', 100)->nullable()->after('notice_period');
            }
            if (!Schema::hasColumn('job_seekers', 'is_confidential')) {
                $table->boolean('is_confidential')->default(true)->after('compensation_expectation');
            }

            // Step 2: Career Scope
            if (!Schema::hasColumn('job_seekers', 'property_types')) {
                $table->json('property_types')->nullable()->after('is_confidential');
            }
            if (!Schema::hasColumn('job_seekers', 'management_types')) {
                $table->json('management_types')->nullable()->after('property_types');
            }
            if (!Schema::hasColumn('job_seekers', 'property_sizes')) {
                $table->json('property_sizes')->nullable()->after('management_types');
            }
            if (!Schema::hasColumn('job_seekers', 'pre_opening_experience')) {
                $table->string('pre_opening_experience', 150)->nullable()->after('property_sizes');
            }
            if (!Schema::hasColumn('job_seekers', 'scope_highlights')) {
                $table->json('scope_highlights')->nullable()->after('pre_opening_experience');
            }

            // Step 3: Systems
            if (!Schema::hasColumn('job_seekers', 'pms_systems')) {
                $table->json('pms_systems')->nullable()->after('scope_highlights');
            }
            if (!Schema::hasColumn('job_seekers', 'pos_systems')) {
                $table->json('pos_systems')->nullable()->after('pms_systems');
            }
            if (!Schema::hasColumn('job_seekers', 'channel_managers')) {
                $table->json('channel_managers')->nullable()->after('pos_systems');
            }
            if (!Schema::hasColumn('job_seekers', 'system_comfort_level')) {
                $table->string('system_comfort_level', 100)->nullable()->after('channel_managers');
            }

            // Step 4: Work Style Sliders (12 values)
            if (!Schema::hasColumn('job_seekers', 'workstyle_scores')) {
                $table->json('workstyle_scores')->nullable()->after('system_comfort_level');
            }

            // Step 5: Preferences
            if (!Schema::hasColumn('job_seekers', 'preferred_culture')) {
                $table->json('preferred_culture')->nullable()->after('workstyle_scores');
            }
            if (!Schema::hasColumn('job_seekers', 'preferred_hotel_types')) {
                $table->json('preferred_hotel_types')->nullable()->after('preferred_culture');
            }
            if (!Schema::hasColumn('job_seekers', 'top_career_priorities')) {
                $table->json('top_career_priorities')->nullable()->after('preferred_hotel_types');
            }

            // Step 6: Growth
            if (!Schema::hasColumn('job_seekers', 'growth_role_next')) {
                $table->string('growth_role_next', 150)->nullable()->after('top_career_priorities');
            }
            if (!Schema::hasColumn('job_seekers', 'growth_property_target')) {
                $table->string('growth_property_target', 255)->nullable()->after('growth_role_next');
            }
            if (!Schema::hasColumn('job_seekers', 'what_brings_best')) {
                $table->json('what_brings_best')->nullable()->after('growth_property_target');
            }
            if (!Schema::hasColumn('job_seekers', 'what_drains_you')) {
                $table->json('what_drains_you')->nullable()->after('what_brings_best');
            }
            if (!Schema::hasColumn('job_seekers', 'non_negotiables')) {
                $table->json('non_negotiables')->nullable()->after('what_drains_you');
            }
            if (!Schema::hasColumn('job_seekers', 'notes')) {
                $table->text('notes')->nullable()->after('non_negotiables');
            }

            // Step 7: Privacy & Status
            if (!Schema::hasColumn('job_seekers', 'visibility_mode')) {
                $table->string('visibility_mode', 50)->default('confidential_search')->after('notes');
            }
            if (!Schema::hasColumn('job_seekers', 'consent_agreed')) {
                $table->boolean('consent_agreed')->default(true)->after('visibility_mode');
            }
            if (!Schema::hasColumn('job_seekers', 'completion_percentage')) {
                $table->unsignedTinyInteger('completion_percentage')->default(14)->after('consent_agreed');
            }
            if (!Schema::hasColumn('job_seekers', 'personality_tag')) {
                $table->string('personality_tag', 100)->default('System Improver')->after('completion_percentage');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_seekers', function (Blueprint $table) {
            $table->dropColumn([
                'current_city',
                'department',
                'notice_period',
                'compensation_expectation',
                'is_confidential',
                'property_types',
                'management_types',
                'property_sizes',
                'pre_opening_experience',
                'scope_highlights',
                'pms_systems',
                'pos_systems',
                'channel_managers',
                'system_comfort_level',
                'workstyle_scores',
                'preferred_culture',
                'preferred_hotel_types',
                'top_career_priorities',
                'growth_role_next',
                'growth_property_target',
                'what_brings_best',
                'what_drains_you',
                'non_negotiables',
                'notes',
                'visibility_mode',
                'consent_agreed',
                'completion_percentage',
                'personality_tag',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Granular Permissions: Meeting Calendar/MOM, Client Chat & Client Portal Visibility
        Schema::table('permissions', function (Blueprint $table) {
            $newCols = [
                'meeting_calendar_manage',
                'meeting_minutes_view',
                'meeting_minutes_manage',
                'project_client_chat_access',
                'client_view_deliverables',
                'client_view_modules',
                'client_view_testcases',
                'client_view_branding',
                'client_view_performance',
                'client_view_tasks',
                'client_view_meetings',
                'client_view_git',
            ];
            foreach ($newCols as $col) {
                if (!Schema::hasColumn('permissions', $col)) {
                    $table->tinyInteger($col)->default(1);
                }
            }
        });

        // 2. Upgrade meetings table: Project link, Discussion Type, Reminders & Meeting Moments (MOM)
        Schema::table('meetings', function (Blueprint $table) {
            if (!Schema::hasColumn('meetings', 'project_id')) {
                $table->unsignedBigInteger('project_id')->nullable()->index()->after('lead_id');
            }
            if (!Schema::hasColumn('meetings', 'discussion_type')) {
                $table->string('discussion_type', 40)->default('general')->after('category_type'); // client_discussion, employee_discussion, general
            }
            if (!Schema::hasColumn('meetings', 'reminder_minutes')) {
                $table->integer('reminder_minutes')->default(15)->after('end_time');
            }
            if (!Schema::hasColumn('meetings', 'reminder_sent_at')) {
                $table->timestamp('reminder_sent_at')->nullable()->after('reminder_minutes');
            }
            if (!Schema::hasColumn('meetings', 'meeting_minutes')) {
                $table->longText('meeting_minutes')->nullable()->after('description');
            }
            if (!Schema::hasColumn('meetings', 'action_items')) {
                $table->text('action_items')->nullable()->after('meeting_minutes');
            }
            if (!Schema::hasColumn('meetings', 'minutes_attachment')) {
                $table->string('minutes_attachment', 500)->nullable()->after('action_items');
            }
            if (!Schema::hasColumn('meetings', 'minutes_attachment_name')) {
                $table->string('minutes_attachment_name', 255)->nullable()->after('minutes_attachment');
            }
            if (!Schema::hasColumn('meetings', 'minutes_updated_by')) {
                $table->unsignedBigInteger('minutes_updated_by')->nullable()->after('minutes_attachment_name');
            }
            if (!Schema::hasColumn('meetings', 'minutes_updated_at')) {
                $table->timestamp('minutes_updated_at')->nullable()->after('minutes_updated_by');
            }
            if (!Schema::hasColumn('meetings', 'visible_to_client')) {
                $table->boolean('visible_to_client')->default(false)->after('minutes_updated_at');
            }
        });

        // 3. Per-project authorized Client Chat employees
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'client_chat_member_ids')) {
                $table->json('client_chat_member_ids')->nullable()->after('git_extra_repos');
            }
        });

        // 4. Dual-channel project chat (team vs client) + Forwarding metadata
        Schema::table('project_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('project_messages', 'chat_channel')) {
                $table->string('chat_channel', 20)->default('team')->index()->after('project_id'); // team, client
            }
            if (!Schema::hasColumn('project_messages', 'forwarded_from_id')) {
                $table->unsignedBigInteger('forwarded_from_id')->nullable()->after('chat_channel');
            }
            if (!Schema::hasColumn('project_messages', 'forwarded_from_channel')) {
                $table->string('forwarded_from_channel', 20)->nullable()->after('forwarded_from_id');
            }
            if (!Schema::hasColumn('project_messages', 'forwarded_by')) {
                $table->unsignedBigInteger('forwarded_by')->nullable()->after('forwarded_from_channel');
            }
            if (!Schema::hasColumn('project_messages', 'forwarded_original_sender')) {
                $table->string('forwarded_original_sender', 150)->nullable()->after('forwarded_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('project_messages', function (Blueprint $table) {
            foreach (['forwarded_original_sender', 'forwarded_by', 'forwarded_from_channel', 'forwarded_from_id', 'chat_channel'] as $col) {
                if (Schema::hasColumn('project_messages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'client_chat_member_ids')) {
                $table->dropColumn('client_chat_member_ids');
            }
        });

        Schema::table('meetings', function (Blueprint $table) {
            foreach ([
                'visible_to_client', 'minutes_updated_at', 'minutes_updated_by',
                'minutes_attachment_name', 'minutes_attachment', 'action_items',
                'meeting_minutes', 'reminder_sent_at', 'reminder_minutes',
                'discussion_type', 'project_id',
            ] as $col) {
                if (Schema::hasColumn('meetings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('permissions', function (Blueprint $table) {
            foreach ([
                'meeting_calendar_manage', 'meeting_minutes_view', 'meeting_minutes_manage',
                'project_client_chat_access', 'client_view_deliverables', 'client_view_modules',
                'client_view_testcases', 'client_view_branding', 'client_view_performance',
                'client_view_tasks', 'client_view_meetings', 'client_view_git',
            ] as $col) {
                if (Schema::hasColumn('permissions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

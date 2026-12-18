<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'client_name')) {
                $table->string('client_name')->nullable()->after('auth_id');
            }
            if (!Schema::hasColumn('tickets', 'project_name')) {
                $table->string('project_name')->nullable()->after('project_id');
            }
            if (!Schema::hasColumn('tickets', 'access_token')) {
                $table->string('access_token', 64)->nullable()->index()->after('ticket_id');
            }
        });

        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            if (!Schema::hasColumn('ticket_feedbacks', 'sender_name')) {
                $table->string('sender_name')->nullable()->after('auth_id');
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'sender_type')) {
                $table->string('sender_type')->default('staff')->after('sender_name'); // 'client', 'staff', 'system'
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'channel')) {
                $table->string('channel')->default('email')->after('sender_type'); // 'email', 'internal'
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'attachment')) {
                $table->string('attachment')->nullable()->after('feedback');
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'message_id')) {
                $table->string('message_id')->nullable()->after('attachment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'client_name')) {
                $table->dropColumn('client_name');
            }
            if (Schema::hasColumn('tickets', 'project_name')) {
                $table->dropColumn('project_name');
            }
            if (Schema::hasColumn('tickets', 'access_token')) {
                $table->dropColumn('access_token');
            }
        });

        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_feedbacks', 'sender_name')) {
                $table->dropColumn('sender_name');
            }
            if (Schema::hasColumn('ticket_feedbacks', 'sender_type')) {
                $table->dropColumn('sender_type');
            }
            if (Schema::hasColumn('ticket_feedbacks', 'attachment')) {
                $table->dropColumn('attachment');
            }
            if (Schema::hasColumn('ticket_feedbacks', 'message_id')) {
                $table->dropColumn('message_id');
            }
        });
    }
};


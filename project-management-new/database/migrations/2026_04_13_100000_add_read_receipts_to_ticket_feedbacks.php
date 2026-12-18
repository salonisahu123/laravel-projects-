<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            if (!Schema::hasColumn('ticket_feedbacks', 'recipient_id')) {
                $table->unsignedBigInteger('recipient_id')->nullable()->after('auth_id');
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'is_read')) {
                $table->boolean('is_read')->default(false)->after('attachment');
            }
            if (!Schema::hasColumn('ticket_feedbacks', 'read_at')) {
                $table->timestamp('read_at')->nullable()->after('is_read');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ticket_feedbacks', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_feedbacks', 'recipient_id')) {
                $table->dropColumn('recipient_id');
            }
            if (Schema::hasColumn('ticket_feedbacks', 'is_read')) {
                $table->dropColumn('is_read');
            }
            if (Schema::hasColumn('ticket_feedbacks', 'read_at')) {
                $table->dropColumn('read_at');
            }
        });
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('project_messages')) {
            Schema::table('project_messages', function (Blueprint $table) {
                if (!Schema::hasColumn('project_messages', 'deleted_for_everyone')) {
                    $table->boolean('deleted_for_everyone')->default(false)->after('read_by');
                }
                if (!Schema::hasColumn('project_messages', 'deleted_by')) {
                    $table->unsignedBigInteger('deleted_by')->nullable()->after('deleted_for_everyone');
                }
                if (!Schema::hasColumn('project_messages', 'deleted_at')) {
                    $table->timestamp('deleted_at')->nullable()->after('deleted_by');
                }
                if (!Schema::hasColumn('project_messages', 'deleted_for_users')) {
                    $table->longText('deleted_for_users')->nullable()->after('deleted_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('project_messages')) {
            Schema::table('project_messages', function (Blueprint $table) {
                foreach (['deleted_for_users', 'deleted_at', 'deleted_by', 'deleted_for_everyone'] as $col) {
                    if (Schema::hasColumn('project_messages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

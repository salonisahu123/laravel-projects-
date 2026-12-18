<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('permissions')) {
            Schema::table('permissions', function (Blueprint $table) {
                if (!Schema::hasColumn('permissions', 'activity_log_view')) {
                    $table->tinyInteger('activity_log_view')->default(1)->after('all_permission_view');
                }
                if (!Schema::hasColumn('permissions', 'activity_log_delete')) {
                    $table->tinyInteger('activity_log_delete')->default(1)->after('activity_log_view');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permissions')) {
            Schema::table('permissions', function (Blueprint $table) {
                if (Schema::hasColumn('permissions', 'activity_log_delete')) {
                    $table->dropColumn('activity_log_delete');
                }
                if (Schema::hasColumn('permissions', 'activity_log_view')) {
                    $table->dropColumn('activity_log_view');
                }
            });
        }
    }
};

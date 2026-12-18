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
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                if (!Schema::hasColumn('attendances', 'duration_seconds')) {
                    $table->unsignedInteger('duration_seconds')->default(0)->after('is_present');
                }
                if (!Schema::hasColumn('attendances', 'duration_minutes')) {
                    $table->unsignedInteger('duration_minutes')->default(0)->after('duration_seconds');
                }
                if (!Schema::hasColumn('attendances', 'attendance_percentage')) {
                    $table->decimal('attendance_percentage', 5, 2)->default(0.00)->after('duration_minutes');
                }
                if (!Schema::hasColumn('attendances', 'matched_by')) {
                    $table->string('matched_by', 50)->nullable()->after('attendance_percentage');
                }
                if (!Schema::hasColumn('attendances', 'join_time')) {
                    $table->timestamp('join_time')->nullable()->after('matched_by');
                }
                if (!Schema::hasColumn('attendances', 'leave_time')) {
                    $table->timestamp('leave_time')->nullable()->after('join_time');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                $columns = ['duration_seconds', 'duration_minutes', 'attendance_percentage', 'matched_by', 'join_time', 'leave_time'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('attendances', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};

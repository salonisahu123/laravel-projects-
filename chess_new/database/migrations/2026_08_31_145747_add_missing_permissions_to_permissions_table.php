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
        Schema::table('permissions', function (Blueprint $table) {
            $table->boolean('staff_add')->default(0);
            $table->boolean('staff_edit')->default(0);
            $table->boolean('staff_delete')->default(0);
            $table->boolean('staff_view')->default(0);
            $table->boolean('staff_view_all')->default(0);

            $table->boolean('attendance_add')->default(0);
            $table->boolean('attendance_edit')->default(0);
            $table->boolean('attendance_delete')->default(0);
            $table->boolean('attendance_view')->default(0);
            $table->boolean('attendance_view_all')->default(0);

            $table->boolean('monthly_class_logs_add')->default(0);
            $table->boolean('monthly_class_logs_edit')->default(0);
            $table->boolean('monthly_class_logs_delete')->default(0);
            $table->boolean('monthly_class_logs_view')->default(0);
            $table->boolean('monthly_class_logs_view_all')->default(0);

            $table->boolean('auto_recordings_add')->default(0);
            $table->boolean('auto_recordings_edit')->default(0);
            $table->boolean('auto_recordings_delete')->default(0);
            $table->boolean('auto_recordings_view')->default(0);
            $table->boolean('auto_recordings_view_all')->default(0);

            $table->boolean('syllabus_add')->default(0);
            $table->boolean('syllabus_edit')->default(0);
            $table->boolean('syllabus_delete')->default(0);
            $table->boolean('syllabus_view')->default(0);
            $table->boolean('syllabus_view_all')->default(0);

            $table->boolean('pgn_library_add')->default(0);
            $table->boolean('pgn_library_edit')->default(0);
            $table->boolean('pgn_library_delete')->default(0);
            $table->boolean('pgn_library_view')->default(0);
            $table->boolean('pgn_library_view_all')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn([
                'staff_add', 'staff_edit', 'staff_delete', 'staff_view', 'staff_view_all',
                'attendance_add', 'attendance_edit', 'attendance_delete', 'attendance_view', 'attendance_view_all',
                'monthly_class_logs_add', 'monthly_class_logs_edit', 'monthly_class_logs_delete', 'monthly_class_logs_view', 'monthly_class_logs_view_all',
                'auto_recordings_add', 'auto_recordings_edit', 'auto_recordings_delete', 'auto_recordings_view', 'auto_recordings_view_all',
                'syllabus_add', 'syllabus_edit', 'syllabus_delete', 'syllabus_view', 'syllabus_view_all',
                'pgn_library_add', 'pgn_library_edit', 'pgn_library_delete', 'pgn_library_view', 'pgn_library_view_all',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('schedules', 'is_manual_recording_password')) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->boolean('is_manual_recording_password')
                    ->default(false)
                    ->after('zoom_recording_password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('schedules', 'is_manual_recording_password')) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->dropColumn('is_manual_recording_password');
            });
        }
    }
};

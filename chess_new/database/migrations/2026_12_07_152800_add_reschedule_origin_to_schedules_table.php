<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('schedules', 'manual_rescheduled_from')) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->date('manual_rescheduled_from')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('schedules', 'manual_rescheduled_from')) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->dropColumn('manual_rescheduled_from');
            });
        }
    }
};
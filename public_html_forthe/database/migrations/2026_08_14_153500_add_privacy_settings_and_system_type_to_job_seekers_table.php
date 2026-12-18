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
            if (!Schema::hasColumn('job_seekers', 'privacy_settings')) {
                $table->json('privacy_settings')->nullable()->after('visibility_mode');
            }
            if (!Schema::hasColumn('job_seekers', 'system_type')) {
                $table->string('system_type', 100)->nullable()->after('pms_systems');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_seekers', function (Blueprint $table) {
            $table->dropColumn(['privacy_settings', 'system_type']);
        });
    }
};

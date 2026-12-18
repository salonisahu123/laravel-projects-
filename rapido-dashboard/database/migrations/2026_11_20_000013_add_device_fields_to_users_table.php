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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'device_type')) {
                $table->string('device_type', 50)->nullable()->after('fcm_token');
            }
            if (! Schema::hasColumn('users', 'device_model')) {
                $table->string('device_model', 100)->nullable()->after('device_type');
            }
            if (! Schema::hasColumn('users', 'app_version')) {
                $table->string('app_version', 50)->nullable()->after('device_model');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['device_type', 'device_model', 'app_version']);
        });
    }
};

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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('device_id')->nullable()->after('face_registered');
        });

        Schema::table('attendance_daily_details', function (Blueprint $table) {
            $table->boolean('is_mock_location')->default(false)->after('punch_in_longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('device_id');
        });

        Schema::table('attendance_daily_details', function (Blueprint $table) {
            $table->dropColumn('is_mock_location');
        });
    }
};

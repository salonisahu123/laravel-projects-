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
        Schema::table('employee_work_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('general_manager_id')->nullable()->after('reporting_manager_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_work_profiles', function (Blueprint $table) {
            $table->dropColumn('general_manager_id');
        });
    }
};

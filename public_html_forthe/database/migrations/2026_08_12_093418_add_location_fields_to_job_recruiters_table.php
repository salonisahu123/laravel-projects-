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
        Schema::table('job_recruiters', function (Blueprint $table) {
            if (!Schema::hasColumn('job_recruiters', 'state_id')) {
                $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('set null')->after('company_website');
            }
            if (!Schema::hasColumn('job_recruiters', 'district_id')) {
                $table->foreignId('district_id')->nullable()->constrained('districts')->onDelete('set null')->after('state_id');
            }
            if (!Schema::hasColumn('job_recruiters', 'city')) {
                $table->string('city', 150)->nullable()->after('district_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_recruiters', function (Blueprint $table) {
            $table->dropForeign(['state_id']);
            $table->dropForeign(['district_id']);
            $table->dropColumn(['state_id', 'district_id', 'city']);
        });
    }
};

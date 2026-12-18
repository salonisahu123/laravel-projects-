<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->string('job_category', 150)->nullable()->after('company_name');
            $table->text('skills')->nullable()->after('experience_required');
            $table->date('application_deadline')->nullable()->after('skills');
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn([
                'job_category',
                'skills',
                'application_deadline',
            ]);
        });
    }
};

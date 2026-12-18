<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applied_jobs', function (Blueprint $table) {
            $table->foreign('job_listing_id')
                ->references('id')
                ->on('job_listings')
                ->cascadeOnDelete();

            $table->foreign('job_seeker_id')
                ->references('id')
                ->on('job_seekers')
                ->nullOnDelete();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('applied_jobs', function (Blueprint $table) {
            $table->dropForeign(['job_listing_id']);
            $table->dropForeign(['job_seeker_id']);
            $table->dropForeign(['auth_id']);
        });
    }
};
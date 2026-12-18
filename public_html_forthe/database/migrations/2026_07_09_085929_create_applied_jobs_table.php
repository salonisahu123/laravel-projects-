<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applied_jobs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('job_listing_id')->nullable();
            $table->unsignedBigInteger('job_seeker_id')->nullable();
            $table->unsignedBigInteger('auth_id')->nullable();

            $table->string('applicant_name')->nullable();
            $table->string('applicant_email')->nullable();
            $table->string('applicant_mobile')->nullable();

            $table->string('resume_file')->nullable();
            $table->text('cover_letter')->nullable();

            $table->enum('status', ['applied', 'shortlisted', 'rejected', 'hired'])->default('applied');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applied_jobs');
    }

};

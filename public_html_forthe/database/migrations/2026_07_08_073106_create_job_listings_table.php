<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auth_id')->nullable();
            $table->unsignedBigInteger('job_recruiter_id')->nullable();

            $table->string('job_title', 200);
            $table->string('company_name', 200)->nullable();
            $table->string('location', 150)->nullable();
            $table->string('job_type', 100)->nullable();
            $table->string('salary_range', 100)->nullable();
            $table->string('experience_required', 100)->nullable();
            $table->text('job_description')->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('job_recruiter_id')
                ->references('id')
                ->on('job_recruiters')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
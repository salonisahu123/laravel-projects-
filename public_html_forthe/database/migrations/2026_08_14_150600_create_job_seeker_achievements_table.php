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
        if (!Schema::hasTable('job_seeker_achievements')) {
            Schema::create('job_seeker_achievements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('job_seeker_id')->constrained('job_seekers')->onDelete('cascade');
                $table->string('title', 255);
                $table->string('area', 150)->nullable();
                $table->string('property_type', 150)->nullable();
                $table->text('context')->nullable();
                $table->text('action_taken')->nullable();
                $table->string('metric_value', 100)->nullable();
                $table->boolean('is_measurable')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_seeker_achievements');
    }
};

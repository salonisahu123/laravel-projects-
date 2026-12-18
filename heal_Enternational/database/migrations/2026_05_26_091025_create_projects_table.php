<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            // Primary Key (BIGINT)
            $table->id();

            // Foreign Key → companies
            $table->foreignId('company_id')
                  ->constrained('companies')
                  ->onDelete('cascade');

            // Project Type
            $table->enum('project_type', ['CTE', 'CTO', 'EC']);

            // Project Name
            $table->string('project_name', 255);

            // Stage 1–9
            $table->enum('stage', ['1','2','3','4','5','6','7','8','9'])->nullable();

            // Application IDs
            $table->string('application_id_parivesh', 100)->nullable();
            $table->string('application_id_mppcb', 100)->nullable();

            // Expected completion date
            $table->date('expected_completion_date')->nullable();

            // Staff IDs (no UUID → use BIGINT array via JSON)
            $table->json('assigned_staff_ids')->nullable();

            // Notes
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
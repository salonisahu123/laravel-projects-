<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_data', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Project relation
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade');

            // Form type
            $table->enum('form_type', ['form_1', 'form_1a']);

            // Dynamic form data (MySQL uses JSON instead of JSONB)
            $table->json('form_data');

            // Generated file (PDF/DOCX)
            $table->text('generated_file_url')->nullable();

            // Generated timestamp
            $table->timestamp('generated_at')->nullable();

            // User who generated form
            $table->foreignId('generated_by_user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Version control
            $table->integer('version')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_data');
    }
};
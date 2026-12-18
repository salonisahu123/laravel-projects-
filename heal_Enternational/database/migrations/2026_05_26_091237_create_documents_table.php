<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Project relation
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade');

            // Category (e.g. water_consent, air_consent)
            $table->string('category', 100);

            // Document name
            $table->string('document_name', 255);

            // Mandatory flag
            $table->boolean('is_mandatory')->default(true);

            // Status
            $table->enum('status', [
                'not_uploaded',
                'uploaded',
                'verified',
                'rejected',
                'not_required'
            ])->default('not_uploaded');

            // File details
            $table->text('file_url')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('file_size_bytes')->nullable();

            // User relations
            $table->foreignId('uploaded_by_user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('verified_by_user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Rejection reason
            $table->text('rejection_reason')->nullable();

            // Version control
            $table->integer('version')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
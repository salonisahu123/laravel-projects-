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
        Schema::create('project_documents', function (Blueprint $table) {

            $table->id();

            // Client/User
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Project
            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            // Document Name
            $table->string('document_name');

            // Uploaded File
            $table->string('doc_file')->nullable();

            // Document Status
            $table->enum('status', [
                'not_uploaded',
                'uploaded',
                'verified',
                'rejected',
                'not_required'
            ])->default('not_uploaded');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_documents');
    }
};
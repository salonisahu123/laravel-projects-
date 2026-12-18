<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // User who performed action
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Related project (optional)
            $table->foreignId('project_id')
                  ->nullable()
                  ->constrained('projects')
                  ->nullOnDelete();

            // Action name (e.g. stage_changed, credential_viewed)
            $table->string('action', 255);

            // Entity type (document, project, task, form etc.)
            $table->string('entity_type', 100);

            // Affected record ID (BIGINT instead of UUID)
            $table->unsignedBigInteger('entity_id');

            // Previous state (JSON instead of JSONB)
            $table->json('old_value')->nullable();

            // New state (JSON instead of JSONB)
            $table->json('new_value')->nullable();

            // IP address (INET replaced with string for MySQL)
            $table->string('ip_address', 45)->nullable();

            // Browser / device info
            $table->text('user_agent')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
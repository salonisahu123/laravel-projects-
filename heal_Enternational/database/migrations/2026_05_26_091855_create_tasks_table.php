<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Project relation
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade');

            // Assigned user
            $table->foreignId('assigned_to_user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Assigned by user
            $table->foreignId('assigned_by_user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Task details
            $table->string('title', 255);

            $table->text('description')->nullable();

            $table->date('due_date')->nullable();

            // Priority
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])
                  ->default('medium');

            // Status
            $table->enum('status', [
                'pending',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
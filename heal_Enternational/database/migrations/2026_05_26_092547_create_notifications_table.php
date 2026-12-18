<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // User relation
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Optional project relation
            $table->foreignId('project_id')
                  ->nullable()
                  ->constrained('projects')
                  ->nullOnDelete();

            // Notification type
            $table->enum('type', [
                'document_missing',
                'status_update',
                'query_raised',
                'deadline',
                'message'
            ]);

            // Content
            $table->string('title', 255);
            $table->text('body')->nullable();

            // Read status
            $table->boolean('is_read')->default(false);

            // Delivery channels
            $table->boolean('sent_via_sms')->default(false);
            $table->boolean('sent_via_email')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Project relation
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade');

            // Sender user
            $table->foreignId('sender_user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Message content
            $table->text('message_text')->nullable();

            // Attachment
            $table->text('attachment_url')->nullable();
            $table->string('attachment_name', 255)->nullable();

            // Read status
            $table->boolean('is_read_by_client')->default(false);
            $table->boolean('is_read_by_staff')->default(false);

            // Message type
            $table->enum('message_type', ['user', 'system'])
                  ->default('user');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
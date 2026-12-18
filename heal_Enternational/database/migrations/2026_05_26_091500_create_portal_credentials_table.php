<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_credentials', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Project relation (ONE TO ONE / UNIQUE)
            $table->foreignId('project_id')
                  ->unique()
                  ->constrained('projects')
                  ->onDelete('cascade');

            // Portal name
            $table->enum('portal_name', ['parivesh', 'mppcb_xgn']);

            // Login credentials (encrypted at application level)
            $table->text('login_id');

            $table->text('password_encrypted');

            // Optional registered mobile (encrypted in app logic)
            $table->string('registered_mobile', 15)->nullable();

            // Tracking fields
            $table->timestamp('last_status_fetched_at')->nullable();

            // Raw portal response (MySQL uses JSON instead of JSONB)
            $table->json('portal_status_raw')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_credentials');
    }
};
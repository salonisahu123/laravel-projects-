<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            // ID (Laravel default safe for MySQL)
            $table->id();

            // =========================
            // REQUIRED COLUMNS (YOUR SCHEMA)
            // =========================

            $table->enum('role', [
                'super_admin',
                'admin',
                'consultant',
                'client'
            ]);

            // ORDER YOU REQUESTED: name → email → mobile
            $table->string('name', 255);

            $table->string('email', 255)->nullable()->unique();

            $table->string('mobile', 15)->nullable()->unique();

            $table->text('password_hash');

            $table->boolean('is_active')->default(true);

            $table->timestamp('last_login_at')->nullable();

            $table->text('otp_hash')->nullable();

            $table->timestamp('otp_expires_at')->nullable();

            $table->integer('failed_login_count')->default(0);

            $table->timestamps();
        });

        // =========================
        // DEFAULT LARAVEL TABLES
        // =========================

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
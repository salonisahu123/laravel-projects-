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
    Schema::create('users', function (Blueprint $table) {
        $table->id();

        // Basic Info
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password')->nullable();
        $table->string('password_word')->nullable();

        // User Type (1=admin, 2=company, 3=employee, 4=client)
        $table->string('is_admin')->default('user');
        $table->string('company_name')->nullable();
        $table->string('company_code')->nullable();
        $table->string('employee_code')->nullable();
        $table->string('website')->nullable();
        $table->string('industry')->nullable();

        // Owner Info
        $table->string('owner_fname')->nullable();
        $table->string('owner_mname')->nullable();
        $table->string('owner_lname')->nullable();

        // Other Details
        $table->string('image')->nullable();
        $table->string('mobile_no')->nullable();
        $table->string('gender')->nullable();
        $table->string('address')->nullable();
        $table->string('joining_date')->nullable();

        // Relations
        $table->unsignedBigInteger('role_id')->nullable();
        $table->unsignedBigInteger('company_id')->nullable(); 
        $table->unsignedBigInteger('auth_id')->nullable(); 

        $table->rememberToken();
        $table->timestamps();

        $table->foreign('role_id')
            ->references('id')
            ->on('roles')
            ->onDelete('set null');

        $table->foreign('company_id')
            ->references('id')
            ->on('users')
            ->onDelete('set null'); 

        $table->foreign('auth_id')
            ->references('id')
            ->on('users')
            ->onDelete('set null');
    });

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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

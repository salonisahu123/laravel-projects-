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
        Schema::create('projects', function (Blueprint $table) {
    $table->id();

    // Relations
    $table->unsignedBigInteger('auth_id')->nullable();     
    $table->unsignedBigInteger('company_id')->nullable();  
    $table->unsignedBigInteger('client_id')->nullable();
    $table->unsignedBigInteger('label_id')->nullable();

    // Basic Info
    $table->string('project_name')->nullable();
    $table->string('project_type')->nullable();

    // Dates
    $table->date('start_date')->nullable();
    $table->date('deadline')->nullable();

    // Details
    $table->longText('description')->nullable();
    $table->string('project_file')->nullable();
    $table->string('project_status')->nullable();

    $table->timestamps();

    // Foreign Keys
    $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('client_id')->references('id')->on('users')->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

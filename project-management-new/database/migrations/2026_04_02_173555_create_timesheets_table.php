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
        Schema::create('timesheets', function (Blueprint $table) {
    $table->id();

    // Relations
    $table->string('related_to')->nullable(); 
    $table->unsignedBigInteger('task_id')->nullable();
    $table->unsignedBigInteger('auth_id')->nullable();
    $table->unsignedBigInteger('company_id')->nullable(); 

    // Details
    $table->string('document')->nullable();
    $table->longText('description')->nullable();

    // Time Tracking
    $table->time('start_time')->nullable();
    $table->time('end_time')->nullable();
    $table->integer('total_time_each')->nullable();

    // Extra
    $table->unsignedBigInteger('timesheet_id')->nullable(); 
    $table->date('date')->nullable();
    $table->string('status')->nullable();

    $table->timestamps();

    // Foreign Keys
    $table->foreign('task_id')->references('id')->on('tasks')->nullOnDelete();
    $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timesheet');
    }
};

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
        Schema::create('meetings', function (Blueprint $table) {
    $table->id();

    // Basic Info
    $table->string('title')->nullable();
    $table->string('category_type')->nullable(); // client / internal
    $table->string('type')->nullable(); // online / offline

    // Date & Time
    $table->date('event_date')->nullable();
    $table->time('start_time')->nullable();
    $table->time('end_time')->nullable();

    // Details
    $table->string('location')->nullable();
    $table->longText('description')->nullable();

    // Relations
    $table->unsignedBigInteger('auth_id')->nullable();
    $table->unsignedBigInteger('company_id')->nullable(); 
    $table->unsignedBigInteger('lead_id')->nullable();

    // Status
    $table->string('meeting_status')->nullable();

    $table->timestamps();

    // Foreign Keys
    $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('lead_id')->references('id')->on('leads')->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};

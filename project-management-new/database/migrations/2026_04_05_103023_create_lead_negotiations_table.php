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
        Schema::create('lead_negotiations', function (Blueprint $table) {
    $table->id();

    // Relations
    $table->unsignedBigInteger('lead_id')->nullable();
    $table->unsignedBigInteger('opportunity_id')->nullable();
    $table->unsignedBigInteger('user_id')->nullable();

    // CRM standard
    $table->unsignedBigInteger('auth_id')->nullable();
    $table->unsignedBigInteger('company_id')->nullable();

    // File & Note
    $table->string('lead_negotiation_file')->nullable();
    $table->text('note')->nullable();

    $table->timestamps();

    // Foreign Keys
    $table->foreign('lead_id')->references('id')->on('leads')->nullOnDelete();
    $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_negotiations');
    }
};

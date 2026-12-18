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
        Schema::create('app_settings', function (Blueprint $table) {
    $table->id();

    // Key-Value Pair
    $table->string('key')->unique();
    $table->text('value')->nullable();

    // CRM standard
    $table->unsignedBigInteger('auth_id')->nullable();
    $table->unsignedBigInteger('company_id')->nullable();

    $table->timestamps();

    // Foreign Keys
    $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};

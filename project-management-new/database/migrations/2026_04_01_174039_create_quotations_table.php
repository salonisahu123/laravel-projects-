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
        Schema::create('quotations', function (Blueprint $table) {
    $table->id();

    // Client Info
    $table->string('client_name')->nullable();
    $table->string('phone')->nullable();
    $table->string('location')->nullable();

    // Type (service/product etc.)
    $table->string('type')->nullable();

    // Amounts
    $table->decimal('quotation_value', 10, 2)->nullable();
    $table->decimal('gst_amount', 10, 2)->nullable();
    $table->decimal('total_amount', 10, 2)->nullable();

    // File
    $table->string('quotation_file')->nullable();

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
        Schema::dropIfExists('quotations');
    }
};

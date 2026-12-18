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
        Schema::create('hr_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('attachment_path')->nullable();
            $table->string('sent_to_type'); // e.g. all, locations, departments, specific_employees
            $table->text('sent_to_details')->nullable(); // JSON or comma separated
            $table->date('send_date')->nullable();
            $table->string('status')->default('sent');
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_notifications');
    }
};

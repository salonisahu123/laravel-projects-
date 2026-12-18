<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('ticket_feedbacks', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('auth_id')->nullable();
        $table->unsignedBigInteger('company_id')->nullable();
        $table->unsignedBigInteger('ticket_id')->nullable();

        $table->text('feedback')->nullable();

        $table->timestamps();

        $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
        $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
        $table->foreign('ticket_id')->references('id')->on('tickets')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_feedbacks');
    }
};

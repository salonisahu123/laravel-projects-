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
    Schema::create('lead_follows', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('lead_id')->nullable();
        $table->unsignedBigInteger('lead_owner_id')->nullable();
        $table->unsignedBigInteger('auth_id')->nullable();

        $table->text('description')->nullable();
        $table->timestamp('scheduled_at')->nullable();

        $table->timestamps();

        $table->foreign('lead_id')->references('id')->on('leads')->nullOnDelete();
        $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_follows');
    }
};

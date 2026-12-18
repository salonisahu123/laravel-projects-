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
    Schema::create('lead_statuses', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('company_id')->nullable();
        $table->unsignedBigInteger('auth_id')->nullable();

        $table->string('status_name')->nullable();

        $table->timestamps();

        $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
        $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_statuses');
    }
};

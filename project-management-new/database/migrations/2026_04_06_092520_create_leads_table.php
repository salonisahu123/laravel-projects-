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
    Schema::create('leads', function (Blueprint $table) {
        $table->id();

        $table->string('fb_lead_id')->nullable();
        $table->string('lead_type')->nullable();
        $table->string('company_name')->nullable();
        $table->string('name')->nullable();

        $table->unsignedBigInteger('lead_status_id')->nullable();
        $table->unsignedBigInteger('lead_owner_id')->nullable();
        $table->unsignedBigInteger('auth_id')->nullable();
        $table->unsignedBigInteger('lead_source_id')->nullable();

        $table->text('address')->nullable();
        $table->string('city')->nullable();
        $table->string('state')->nullable();
        $table->string('district')->nullable();
        $table->string('country')->nullable();

        $table->string('phone')->nullable();
        $table->string('website')->nullable();

        $table->unsignedBigInteger('label_id')->nullable();
        $table->longText('description')->nullable();

        $table->timestamps();

        // FK
        $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
        $table->foreign('lead_status_id')->references('id')->on('lead_statuses')->nullOnDelete();
        $table->foreign('lead_source_id')->references('id')->on('lead_sources')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};

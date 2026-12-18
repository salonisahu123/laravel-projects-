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
       Schema::create('opportunity_notes', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('lead_converted_id')->nullable();

    $table->unsignedBigInteger('auth_id')->nullable();
    $table->unsignedBigInteger('company_id')->nullable();

    $table->text('note')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunity_notes');
    }
};

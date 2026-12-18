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
         Schema::create('lead_quotation', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('lead_id')->nullable();
        $table->unsignedBigInteger('user_id')->nullable();
        $table->string('lead_quotation_file')->nullable();

        $table->timestamps();

        $table->foreign('lead_id')->references('id')->on('leads')->nullOnDelete();
        $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_quotation');
    }
};

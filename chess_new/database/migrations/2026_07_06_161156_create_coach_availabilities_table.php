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
        Schema::create('coach_availabilities', function (Blueprint $table) {

    $table->id();

    $table->foreignId('coach_id')
          ->constrained('coaches')
          ->cascadeOnDelete();

    $table->string('day');

    $table->time('start_time')->nullable();

    $table->time('end_time')->nullable();

    $table->boolean('is_available')->default(true);

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coach_availabilities');
    }
};

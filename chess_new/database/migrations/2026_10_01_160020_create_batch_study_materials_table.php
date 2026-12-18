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
        Schema::create('batch_study_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('study_material_id');
            $table->integer('batch_id');
            $table->timestamps();

            $table->foreign('study_material_id')->references('id')->on('study_materials')->onDelete('cascade');
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->unique(['study_material_id', 'batch_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_study_materials');
    }
};

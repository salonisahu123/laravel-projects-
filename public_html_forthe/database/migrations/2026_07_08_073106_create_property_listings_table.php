<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_listings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auth_id')->nullable();
            $table->unsignedBigInteger('property_consultant_id')->nullable();

            $table->string('property_title', 200);
            $table->string('property_type', 150)->nullable();
            $table->string('city', 150)->nullable();
            $table->string('state', 150)->nullable();
            $table->string('price_range', 150)->nullable();
            $table->text('description')->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('property_consultant_id')
                ->references('id')
                ->on('property_consultants')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_listings');
    }
};
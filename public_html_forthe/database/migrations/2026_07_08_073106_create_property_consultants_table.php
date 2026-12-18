<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_consultants', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auth_id')->nullable();

            $table->string('first_name', 150);
            $table->string('last_name', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('mobile', 30)->nullable();

            $table->string('company_name', 200)->nullable();
            $table->string('specialization', 200)->nullable();
            $table->string('city', 150)->nullable();
            $table->string('state', 150)->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_consultants');
    }
};
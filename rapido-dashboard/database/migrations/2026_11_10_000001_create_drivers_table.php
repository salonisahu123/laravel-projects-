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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('vehicle_type')->default('Bike'); // Bike, Auto, Car, Taxi
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_number');
            $table->string('license_number');
            $table->string('status')->default('active'); // active, inactive
            $table->string('avatar')->nullable();
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};


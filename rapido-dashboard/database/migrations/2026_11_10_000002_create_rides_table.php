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
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->string('ride_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->string('pickup_address');
            $table->string('dropoff_address');
            $table->string('vehicle_type')->default('Bike'); // Bike, Auto, Car, Taxi
            $table->decimal('distance_km', 6, 2)->default(0.00);
            $table->decimal('fare_amount', 10, 2)->default(0.00); // ETB (Ethiopian Birr)
            $table->string('status')->default('completed'); // pending, accepted, in_progress, completed, cancelled
            $table->string('payment_method')->default('Telebirr'); // Cash, Telebirr, CBE Birr
            $table->string('payment_status')->default('paid'); // pending, paid
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};


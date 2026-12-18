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
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->string('consignment_code')->unique();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->string('package_category')->default('Documents');
            $table->decimal('weight_kg', 5, 2)->default(1.00);
            $table->string('pickup_address');
            $table->string('dropoff_address');
            $table->decimal('price_quote', 10, 2);
            $table->string('pickup_otp', 10);
            $table->string('delivery_otp', 10);
            $table->string('status')->default('order_created'); // order_created, in_transit, delivered, cancelled
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};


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
        Schema::table('rides', function (Blueprint $table) {
            $table->string('start_otp', 10)->nullable()->after('status');
            $table->decimal('driver_lat_at_pickup', 10, 7)->nullable()->after('dropoff_address');
            $table->decimal('driver_lng_at_pickup', 10, 7)->nullable()->after('driver_lat_at_pickup');
            $table->timestamp('arrived_at')->nullable()->after('driver_lng_at_pickup');
            $table->timestamp('started_at')->nullable()->after('arrived_at');
            $table->timestamp('completed_at')->nullable()->after('started_at');
            $table->timestamp('cancelled_at')->nullable()->after('completed_at');
            $table->decimal('cash_collected', 10, 2)->default(0.00)->after('payment_status');
            $table->decimal('base_fare', 10, 2)->default(40.00)->after('fare_amount');
            $table->decimal('distance_fare', 10, 2)->default(0.00)->after('base_fare');
            $table->decimal('tax_amount', 10, 2)->default(0.00)->after('distance_fare');
            $table->decimal('platform_fee', 10, 2)->default(0.00)->after('tax_amount');
            $table->decimal('captain_earnings', 10, 2)->default(0.00)->after('platform_fee');
            $table->tinyInteger('rider_rating')->nullable()->after('cancellation_reason');
            $table->json('rider_feedback_tags')->nullable()->after('rider_rating');
            $table->tinyInteger('captain_rating')->nullable()->after('rider_feedback_tags');
            $table->json('captain_feedback_tags')->nullable()->after('captain_rating');
            $table->boolean('is_scheduled')->default(false)->after('captain_feedback_tags');
            $table->timestamp('scheduled_at')->nullable()->after('is_scheduled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->dropColumn([
                'start_otp',
                'driver_lat_at_pickup',
                'driver_lng_at_pickup',
                'arrived_at',
                'started_at',
                'completed_at',
                'cancelled_at',
                'cash_collected',
                'base_fare',
                'distance_fare',
                'tax_amount',
                'platform_fee',
                'captain_earnings',
                'rider_rating',
                'rider_feedback_tags',
                'captain_rating',
                'captain_feedback_tags',
                'is_scheduled',
                'scheduled_at',
            ]);
        });
    }
};


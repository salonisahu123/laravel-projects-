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
            $table->decimal('pickup_lat', 10, 7)->nullable()->after('pickup_address');
            $table->decimal('pickup_lng', 10, 7)->nullable()->after('pickup_lat');
            $table->decimal('dropoff_lat', 10, 7)->nullable()->after('dropoff_address');
            $table->decimal('dropoff_lng', 10, 7)->nullable()->after('dropoff_lat');
            $table->integer('duration_mins')->default(15)->after('distance_km');
            $table->string('service_type')->default('cab_comfort')->after('vehicle_type');
            $table->string('service_title')->nullable()->after('service_type');
            $table->string('promo_code')->nullable()->after('payment_status');
            $table->decimal('discount_amount', 10, 2)->default(0.00)->after('promo_code');
            $table->decimal('tip_amount', 10, 2)->default(0.00)->after('cash_collected');
            $table->string('tip_payment_mode')->nullable()->after('tip_amount');
            $table->text('rider_feedback')->nullable()->after('rider_rating');
        });

        Schema::create('user_sos_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('booking_code')->nullable();
            $table->decimal('current_lat', 10, 7);
            $table->decimal('current_lng', 10, 7);
            $table->string('dialed_number', 20)->default('112');
            $table->integer('battery_percent')->nullable();
            $table->string('status')->default('triggered');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_sos_alerts');

        Schema::table('rides', function (Blueprint $table) {
            $table->dropColumn([
                'pickup_lat',
                'pickup_lng',
                'dropoff_lat',
                'dropoff_lng',
                'duration_mins',
                'service_type',
                'service_title',
                'promo_code',
                'discount_amount',
                'tip_amount',
                'tip_payment_mode',
                'rider_feedback',
            ]);
        });
    }
};


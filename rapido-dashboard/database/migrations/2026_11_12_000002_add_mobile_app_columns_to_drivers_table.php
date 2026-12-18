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
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('city')->nullable()->after('address');
            $table->string('emergency_contact')->nullable()->after('phone');
            $table->boolean('is_online')->default(false)->after('status');
            $table->decimal('current_lat', 10, 7)->nullable()->after('is_online');
            $table->decimal('current_lng', 10, 7)->nullable()->after('current_lat');
            $table->float('current_bearing')->default(0)->after('current_lng');
            $table->float('current_speed')->default(0)->after('current_bearing');
            $table->string('active_vehicle_id')->nullable()->after('current_speed');
            $table->tinyInteger('kyc_step')->default(0)->after('verification_status');
            $table->text('rejection_reason')->nullable()->after('kyc_step');
            $table->text('fcm_token')->nullable()->after('rejection_reason');
            $table->string('aadhar_card')->nullable()->after('vehicle_document');
            $table->string('driving_license')->nullable()->after('aadhar_card');
            $table->string('vehicle_rc')->nullable()->after('driving_license');
            $table->string('driver_selfie')->nullable()->after('vehicle_rc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn([
                'city',
                'emergency_contact',
                'is_online',
                'current_lat',
                'current_lng',
                'current_bearing',
                'current_speed',
                'active_vehicle_id',
                'kyc_step',
                'rejection_reason',
                'fcm_token',
                'aadhar_card',
                'driving_license',
                'vehicle_rc',
                'driver_selfie',
            ]);
        });
    }
};


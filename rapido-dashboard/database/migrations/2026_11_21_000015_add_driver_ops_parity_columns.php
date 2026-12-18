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
            if (! Schema::hasColumn('rides', 'toll_charges')) {
                $table->decimal('toll_charges', 10, 2)->default(0.00)->after('cash_collected');
            }
            if (! Schema::hasColumn('rides', 'parking_charges')) {
                $table->decimal('parking_charges', 10, 2)->default(0.00)->after('toll_charges');
            }
            if (! Schema::hasColumn('rides', 'toll_receipt_url')) {
                $table->string('toll_receipt_url')->nullable()->after('parking_charges');
            }
            if (! Schema::hasColumn('rides', 'toll_location_note')) {
                $table->string('toll_location_note')->nullable()->after('toll_receipt_url');
            }
            if (! Schema::hasColumn('rides', 'cancellation_fee_credited')) {
                $table->decimal('cancellation_fee_credited', 10, 2)->default(0.00)->after('cancellation_reason');
            }
        });

        Schema::table('drivers', function (Blueprint $table) {
            if (! Schema::hasColumn('drivers', 'destination_filter_address')) {
                $table->string('destination_filter_address')->nullable()->after('is_online');
            }
            if (! Schema::hasColumn('drivers', 'destination_filter_lat')) {
                $table->decimal('destination_filter_lat', 10, 7)->nullable()->after('destination_filter_address');
            }
            if (! Schema::hasColumn('drivers', 'destination_filter_lng')) {
                $table->decimal('destination_filter_lng', 10, 7)->nullable()->after('destination_filter_lat');
            }
            if (! Schema::hasColumn('drivers', 'destination_filter_radius_km')) {
                $table->decimal('destination_filter_radius_km', 5, 2)->nullable()->after('destination_filter_lng');
            }
            if (! Schema::hasColumn('drivers', 'destination_filters_remaining_today')) {
                $table->integer('destination_filters_remaining_today')->default(2)->after('destination_filter_radius_km');
            }
            if (! Schema::hasColumn('drivers', 'is_duty_paused')) {
                $table->boolean('is_duty_paused')->default(false)->after('destination_filters_remaining_today');
            }
            if (! Schema::hasColumn('drivers', 'duty_paused_until')) {
                $table->timestamp('duty_paused_until')->nullable()->after('is_duty_paused');
            }
            if (! Schema::hasColumn('drivers', 'duty_pause_reason')) {
                $table->string('duty_pause_reason')->nullable()->after('duty_paused_until');
            }
            if (! Schema::hasColumn('drivers', 'pre_duty_safety_approved_at')) {
                $table->timestamp('pre_duty_safety_approved_at')->nullable()->after('duty_pause_reason');
            }
        });

        Schema::table('sos_alerts', function (Blueprint $table) {
            if (! Schema::hasColumn('sos_alerts', 'alert_code')) {
                $table->string('alert_code')->nullable()->after('id');
            }
            if (! Schema::hasColumn('sos_alerts', 'resolution_reason')) {
                $table->string('resolution_reason')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->dropColumn([
                'toll_charges',
                'parking_charges',
                'toll_receipt_url',
                'toll_location_note',
                'cancellation_fee_credited',
            ]);
        });

        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn([
                'destination_filter_address',
                'destination_filter_lat',
                'destination_filter_lng',
                'destination_filter_radius_km',
                'destination_filters_remaining_today',
                'is_duty_paused',
                'duty_paused_until',
                'duty_pause_reason',
                'pre_duty_safety_approved_at',
            ]);
        });

        Schema::table('sos_alerts', function (Blueprint $table) {
            $table->dropColumn(['alert_code', 'resolution_reason']);
        });
    }
};

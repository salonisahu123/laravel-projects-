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
        Schema::table('parcels', function (Blueprint $table) {
            if (! Schema::hasColumn('parcels', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('consignment_code')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('parcels', 'vehicle_type')) {
                $table->string('vehicle_type')->default('2_wheeler')->after('package_category');
            }
            if (! Schema::hasColumn('parcels', 'weight_label')) {
                $table->string('weight_label')->nullable()->after('weight_kg');
            }
            if (! Schema::hasColumn('parcels', 'pickup_lat')) {
                $table->decimal('pickup_lat', 10, 7)->nullable()->after('pickup_address');
            }
            if (! Schema::hasColumn('parcels', 'pickup_lng')) {
                $table->decimal('pickup_lng', 10, 7)->nullable()->after('pickup_lat');
            }
            if (! Schema::hasColumn('parcels', 'dropoff_lat')) {
                $table->decimal('dropoff_lat', 10, 7)->nullable()->after('dropoff_address');
            }
            if (! Schema::hasColumn('parcels', 'dropoff_lng')) {
                $table->decimal('dropoff_lng', 10, 7)->nullable()->after('dropoff_lat');
            }
            if (! Schema::hasColumn('parcels', 'package_notes')) {
                $table->text('package_notes')->nullable()->after('dropoff_lng');
            }
            if (! Schema::hasColumn('parcels', 'insurance_opted')) {
                $table->boolean('insurance_opted')->default(false)->after('package_notes');
            }
            if (! Schema::hasColumn('parcels', 'payment_mode')) {
                $table->string('payment_mode')->default('Cash')->after('insurance_opted');
            }
            if (! Schema::hasColumn('parcels', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('payment_mode');
            }
            if (! Schema::hasColumn('parcels', 'share_token')) {
                $table->string('share_token')->nullable()->unique()->after('status');
            }
            if (! Schema::hasColumn('parcels', 'cancellation_reason')) {
                $table->string('cancellation_reason')->nullable()->after('share_token');
            }
            if (! Schema::hasColumn('parcels', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('cancellation_reason');
            }
            if (! Schema::hasColumn('parcels', 'courier_rating')) {
                $table->unsignedTinyInteger('courier_rating')->nullable()->after('cancelled_at');
            }
            if (! Schema::hasColumn('parcels', 'courier_feedback')) {
                $table->text('courier_feedback')->nullable()->after('courier_rating');
            }
            if (! Schema::hasColumn('parcels', 'pod_slip_url')) {
                $table->string('pod_slip_url')->nullable()->after('courier_feedback');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parcels', function (Blueprint $table) {
            $columns = [
                'user_id',
                'vehicle_type',
                'weight_label',
                'pickup_lat',
                'pickup_lng',
                'dropoff_lat',
                'dropoff_lng',
                'package_notes',
                'insurance_opted',
                'payment_mode',
                'payment_status',
                'share_token',
                'cancellation_reason',
                'cancelled_at',
                'courier_rating',
                'courier_feedback',
                'pod_slip_url',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('parcels', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

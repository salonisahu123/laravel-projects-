<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->foreignId('state_id')
                ->nullable()
                ->after('listing_type')
                ->constrained('states')
                ->nullOnDelete();

            $table->foreignId('district_id')
                ->nullable()
                ->after('state_id')
                ->constrained('districts')
                ->nullOnDelete();

            if (!Schema::hasColumn('property_listings', 'pincode')) {
                $table->string('pincode', 10)
                    ->nullable()
                    ->after('city');
            }

            if (!Schema::hasColumn('property_listings', 'price')) {
                $table->decimal('price', 15, 2)
                    ->nullable()
                    ->after('pincode');
            }
        });

        Schema::table('property_listings', function (Blueprint $table) {
            if (Schema::hasColumn('property_listings', 'state')) {
                $table->dropColumn('state');
            }

            if (Schema::hasColumn('property_listings', 'price_range')) {
                $table->dropColumn('price_range');
            }
        });
    }

    public function down(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->string('state', 150)
                ->nullable()
                ->after('city');

            $table->string('price_range', 150)
                ->nullable()
                ->after('state');

            $table->dropForeign(['district_id']);
            $table->dropForeign(['state_id']);

            $table->dropColumn([
                'district_id',
                'state_id',
                'pincode',
                'price',
            ]);
        });
    }
};
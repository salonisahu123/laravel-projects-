<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->foreignId('state_id')
                ->nullable()
                ->after('quantity_available')
                ->constrained('states')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('district_id')
                ->nullable()
                ->after('state_id')
                ->constrained('districts')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('pincode', 10)
                ->nullable()
                ->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->dropForeign(['district_id']);
            $table->dropForeign(['state_id']);

            $table->dropColumn([
                'state_id',
                'district_id',
                'pincode',
            ]);
        });
    }
};
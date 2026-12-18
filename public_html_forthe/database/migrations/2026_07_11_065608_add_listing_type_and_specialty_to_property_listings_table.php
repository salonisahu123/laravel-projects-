<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->string('listing_type', 100)
                ->nullable()
                ->after('property_title');

            $table->string('specialty', 100)
                ->nullable()
                ->after('listing_type');
        });
    }

    public function down(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->dropColumn([
                'listing_type',
                'specialty',
            ]);
        });
    }
};
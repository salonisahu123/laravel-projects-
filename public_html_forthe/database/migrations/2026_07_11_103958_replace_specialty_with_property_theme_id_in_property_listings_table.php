<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->foreignId('property_theme_id')
                ->nullable()
                ->after('listing_type')
                ->constrained('property_themes')
                ->nullOnDelete();

            $table->dropColumn('specialty');
        });
    }

    public function down(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->string('specialty', 100)
                ->nullable()
                ->after('listing_type');

            $table->dropForeign([
                'property_theme_id',
            ]);

            $table->dropColumn('property_theme_id');
        });
    }
};
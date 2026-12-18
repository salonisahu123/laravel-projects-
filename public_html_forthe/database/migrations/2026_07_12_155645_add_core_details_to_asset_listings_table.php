<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->foreignId('asset_subcategory_id')
                ->nullable()
                ->after('asset_category_id')
                ->constrained('asset_subcategories')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('brand', 150)
                ->nullable()
                ->after('asset_title');

            $table->string('model', 150)
                ->nullable()
                ->after('brand');

            $table->unsignedSmallInteger('year_purchased')
                ->nullable()
                ->after('model');

            $table->string('quantity_available', 150)
                ->nullable()
                ->after('quantity');

            $table->string('price_tag', 100)
                ->nullable()
                ->after('price');

            $table->boolean('under_amc')
                ->default(false)
                ->after('price_tag');

            $table->boolean('warranty_available')
                ->default(false)
                ->after('under_amc');
        });
    }

    public function down(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->dropForeign([
                'asset_subcategory_id',
            ]);

            $table->dropColumn([
                'asset_subcategory_id',
                'brand',
                'model',
                'year_purchased',
                'quantity_available',
                'price_tag',
                'under_amc',
                'warranty_available',
            ]);
        });
    }
};
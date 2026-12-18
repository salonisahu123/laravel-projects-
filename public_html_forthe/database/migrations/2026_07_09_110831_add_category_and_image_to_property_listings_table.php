<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->unsignedBigInteger('property_category_id')->nullable()->after('auth_id');
            $table->string('image')->nullable()->after('price_range');

            $table->foreign('property_category_id')
                ->references('id')
                ->on('property_categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->dropForeign(['property_category_id']);
            $table->dropColumn(['property_category_id', 'image']);
        });
    }
};

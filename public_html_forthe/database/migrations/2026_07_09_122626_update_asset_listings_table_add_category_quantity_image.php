<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            if (Schema::hasColumn('asset_listings', 'asset_category')) {
                $table->dropColumn('asset_category');
            }

            $table->unsignedBigInteger('asset_category_id')->nullable()->after('auth_id');
            $table->integer('quantity')->nullable()->after('price');
            $table->string('image')->nullable()->after('state');

            $table->foreign('asset_category_id')
                ->references('id')
                ->on('asset_categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->dropForeign(['asset_category_id']);
            $table->dropColumn(['asset_category_id', 'quantity', 'image']);
            $table->string('asset_category', 150)->nullable()->after('asset_title');
        });
    }

};

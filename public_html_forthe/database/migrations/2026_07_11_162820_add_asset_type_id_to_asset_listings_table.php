<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->foreignId('asset_type_id')
                ->nullable()
                ->after('asset_category_id')
                ->constrained('asset_types')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('asset_listings', function (Blueprint $table) {
            $table->dropForeign(['asset_type_id']);
            $table->dropColumn('asset_type_id');
        });
    }
};
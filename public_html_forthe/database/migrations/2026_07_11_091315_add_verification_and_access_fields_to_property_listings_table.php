<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->boolean('is_document_verified')
                ->default(false)
                ->after('specialty');

            $table->boolean('is_owner_verified')
                ->default(false)
                ->after('is_document_verified');

            $table->boolean('is_insight_verified')
                ->default(false)
                ->after('is_owner_verified');

            $table->boolean('is_nda_required')
                ->default(false)
                ->after('is_insight_verified');

            $table->string('access_type', 50)
                ->nullable()
                ->after('is_nda_required');

            $table->string('access_note', 255)
                ->nullable()
                ->after('access_type');
        });
    }

    public function down(): void
    {
        Schema::table('property_listings', function (Blueprint $table) {
            $table->dropColumn([
                'is_document_verified',
                'is_owner_verified',
                'is_insight_verified',
                'is_nda_required',
                'access_type',
                'access_note',
            ]);
        });
    }
};
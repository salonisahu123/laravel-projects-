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
        Schema::table('coaches', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->change();
            $table->integer('experience')->nullable()->default(0)->change();
            $table->integer('charges')->nullable()->default(0)->change();
            $table->string('city_country', 255)->nullable()->change();
            $table->string('qualification', 255)->nullable()->change();
            $table->string('fide_id', 50)->nullable()->change();
            $table->integer('rating')->nullable()->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep as is
    }
};

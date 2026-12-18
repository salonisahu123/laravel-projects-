<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_banners', function (Blueprint $table) {
            $table->text('image_url')->nullable()->change();
        });

        Schema::table('recruiters', function (Blueprint $table) {
            $table->text('logo_url')->nullable()->change();
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->text('photo_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('hero_banners', function (Blueprint $table) {
            $table->string('image_url')->nullable()->change();
        });
    }
};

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
        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('seo_title');
            $table->text('seo_description');
            $table->text('seo_keywords');
            $table->string('department');
            $table->string('department_label');
            $table->string('category');
            $table->string('hero_icon');
            $table->string('tagline');
            $table->string('logo_path');
            $table->string('emblem_footer');
            $table->string('overview_badge');
            $table->text('overview');
            $table->string('focus_badge');
            $table->string('focus_title');
            $table->json('focus_areas');
            $table->string('activities_badge');
            $table->string('activities_title');
            $table->text('activities_description');
            $table->json('activities');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clubs');
    }
};

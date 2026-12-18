<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_banners', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_url')->default('/assets/pharmacy_campus_building.jpg');
            $table->text('features')->nullable();
            $table->string('primary_btn_label')->nullable()->default('Apply Now');
            $table->string('primary_btn_url')->nullable()->default('/admissions');
            $table->string('secondary_btn_label')->nullable();
            $table->string('secondary_btn_url')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('program_batch');
            $table->text('quote');
            $table->string('photo_url')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('recruiters', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('logo_url')->nullable();
            $table->string('package_info')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group')->default('general');
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('recruiters');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('hero_banners');
    }
};

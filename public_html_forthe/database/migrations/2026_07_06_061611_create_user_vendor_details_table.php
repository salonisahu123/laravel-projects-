<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_vendor_details', function (Blueprint $table) {
            $table->id();

            // user_vendor_details.auth_id -> users.id
            $table->unsignedBigInteger('auth_id')->unique();

            // Required fields
            $table->unsignedBigInteger('category_id');
            $table->string('company_name', 150);
            $table->unsignedBigInteger('state_id');
            $table->unsignedBigInteger('service_geography_id');
            $table->unsignedBigInteger('hospitality_experience_id');

            // Optional fields
            $table->unsignedBigInteger('hotel_category_id')->nullable();
            $table->unsignedBigInteger('project_size_id')->nullable();
            $table->unsignedBigInteger('luxury_level_id')->nullable();

            $table->boolean('profile_completed')->default(false);
            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('category_id')
                ->references('id')
                ->on('vendor_categories')
                ->restrictOnDelete();

            $table->foreign('state_id')
                ->references('id')
                ->on('states')
                ->restrictOnDelete();

            $table->foreign('service_geography_id')
                ->references('id')
                ->on('service_geographies')
                ->restrictOnDelete();

            $table->foreign('hospitality_experience_id')
                ->references('id')
                ->on('hospitality_experiences')
                ->restrictOnDelete();

            $table->foreign('hotel_category_id')
                ->references('id')
                ->on('hotel_categories')
                ->nullOnDelete();

            $table->foreign('project_size_id')
                ->references('id')
                ->on('project_sizes')
                ->nullOnDelete();

            $table->foreign('luxury_level_id')
                ->references('id')
                ->on('luxury_levels')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_vendor_details');
    }
};
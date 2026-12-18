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
        Schema::create('property_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auth_id')->nullable()->constrained('users')->nullOnDelete();

            // Step 1: Who you are
            $table->string('name', 150);
            $table->string('company_name', 200)->nullable();
            $table->string('role_type', 100);
            $table->string('mobile', 25);
            $table->string('email', 150);
            $table->string('city', 150)->nullable();
            $table->foreignId('state_id')->nullable()->constrained('states')->nullOnDelete();

            // Step 2: What you're looking for
            $table->string('looking_for', 150);
            $table->string('opportunity_cluster', 150);
            $table->foreignId('preferred_state_id')->nullable()->constrained('states')->nullOnDelete();
            $table->foreignId('preferred_district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->string('hotel_type', 100)->nullable();
            $table->string('keys_range', 100)->nullable();
            $table->string('deal_model_interest', 100)->nullable();
            $table->string('budget_range', 100)->nullable();

            // Step 3: Readiness
            $table->string('hospitality_experience', 150)->nullable();
            $table->string('hotels_owned', 255)->nullable();
            $table->string('timeline', 100)->nullable();
            $table->string('funding_status', 100)->nullable();
            $table->string('nda_willingness', 50)->nullable();
            $table->string('advisor_support', 50)->nullable();
            $table->string('seriousness_level', 100)->nullable();
            $table->text('notes')->nullable();

            // Status & review
            $table->enum('review_status', ['new', 'contacted', 'shortlisted', 'closed'])->default('new');
            $table->boolean('status')->default(true);

            $table->timestamps();

            // Indexes
            $table->index('email');
            $table->index('mobile');
            $table->index('review_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_interests');
    }
};

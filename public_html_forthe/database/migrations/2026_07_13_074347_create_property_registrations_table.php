<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_registrations', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('mobile', 25);

            $table->string('company_name', 200)->nullable();

            $table->foreignId('property_category_id')
                ->nullable()
                ->constrained('property_categories')
                ->nullOnDelete();

            $table->foreignId('state_id')
                ->nullable()
                ->constrained('states')
                ->nullOnDelete();

            $table->foreignId('district_id')
                ->nullable()
                ->constrained('districts')
                ->nullOnDelete();

            $table->string('city', 150)->nullable();

            $table->enum('registration_type', [
                'property_owner',
                'property_buyer',
                'property_broker',
                'property_consultant',
                'hotel_operator',
                'hotel_developer',
                'investor',
            ]);

            $table->string('property_name', 200)->nullable();

            $table->text('message')->nullable();

            $table->enum('review_status', [
                'new',
                'contacted',
                'approved',
                'rejected',
            ])->default('new');

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index('email');
            $table->index('mobile');
            $table->index('registration_type');
            $table->index('review_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_registrations');
    }
};
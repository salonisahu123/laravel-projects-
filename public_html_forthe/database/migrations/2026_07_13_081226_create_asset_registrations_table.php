<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_registrations', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('mobile', 25);
            $table->string('company_name', 200)->nullable();

            $table->enum('registration_type', [
                'asset_seller',
                'asset_buyer',
                'asset_dealer',
                'asset_consultant',
                'hotel_owner',
                'hotel_operator',
            ]);

            $table->foreignId('asset_category_id')
                ->nullable()
                ->constrained('asset_categories')
                ->nullOnDelete();

            $table->foreignId('asset_subcategory_id')
                ->nullable()
                ->constrained('asset_subcategories')
                ->nullOnDelete();

            $table->foreignId('asset_type_id')
                ->nullable()
                ->constrained('asset_types')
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

            $table->string('asset_name', 200)->nullable();
            $table->string('quantity_requirement', 150)->nullable();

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
        Schema::dropIfExists('asset_registrations');
    }
};
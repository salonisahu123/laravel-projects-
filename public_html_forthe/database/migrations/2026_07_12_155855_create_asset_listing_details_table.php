<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_listing_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_listing_id')
                ->unique()
                ->constrained('asset_listings')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Inspection
            $table->string('inspection_allowed', 100)
                ->nullable();

            // Media availability
            $table->boolean('photos_available')
                ->default(false);

            $table->boolean('video_available')
                ->default(false);

            // Logistics
            $table->boolean('packing_available')
                ->default(false);

            $table->string('transport_support', 100)
                ->nullable();

            $table->boolean('immediate_availability')
                ->default(false);

            // Sale information
            $table->string('reason_for_sale', 150)
                ->nullable();

            $table->string('ideal_buyer', 255)
                ->nullable();

            // Contact details
            $table->string('contact_name', 150)
                ->nullable();

            $table->string('contact_mobile', 25)
                ->nullable();

            $table->string('contact_email', 150)
                ->nullable();

            $table->text('seller_notes')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_listing_details');
    }
};
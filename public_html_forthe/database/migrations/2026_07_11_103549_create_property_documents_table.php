<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_listing_id')
                ->constrained('property_listings')
                ->cascadeOnDelete();

            $table->string('document_name', 150);

            $table->string('document_type', 100)
                ->nullable();

            $table->string('file', 255);

            $table->enum('verification_status', [
                'pending',
                'verified',
                'rejected',
            ])->default('pending');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')
                ->nullable();

            $table->text('remark')
                ->nullable();

            $table->unsignedInteger('sort_order')
                ->default(0);

            $table->timestamps();

            $table->index([
                'property_listing_id',
                'verification_status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_documents');
    }
};
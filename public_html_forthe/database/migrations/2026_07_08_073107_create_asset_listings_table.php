<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_listings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auth_id')->nullable();
            $table->unsignedBigInteger('asset_seller_id')->nullable();

            $table->string('asset_title', 200);
            $table->string('asset_category', 150)->nullable();
            $table->string('condition', 100)->nullable();
            $table->string('price', 100)->nullable();
            $table->string('city', 150)->nullable();
            $table->string('state', 150)->nullable();
            $table->text('description')->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('auth_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('asset_seller_id')
                ->references('id')
                ->on('asset_sellers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_listings');
    }
};
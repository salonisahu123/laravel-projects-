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
        Schema::create('card_holders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('steel')->index(); // steel, cutout, arched, rfid
            $table->string('badge')->nullable();
            $table->string('image');
            $table->text('description')->nullable();
            $table->text('specs')->nullable(); // JSON or comma-separated chips
            $table->string('retail_price')->nullable();
            $table->string('bulk_price')->nullable();
            $table->text('inquiry_text')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_holders');
    }
};

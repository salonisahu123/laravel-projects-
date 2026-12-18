<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_enquiries', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('property_listing_id');

            $table->string('name', 150);
            $table->string('email', 150)->nullable();
            $table->string('mobile', 30)->nullable();
            $table->text('message')->nullable();

            $table->enum('status', ['new', 'contacted', 'closed'])->default('new');

            $table->timestamps();

            $table->foreign('property_listing_id')
                ->references('id')
                ->on('property_listings')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_enquiries');
    }
};

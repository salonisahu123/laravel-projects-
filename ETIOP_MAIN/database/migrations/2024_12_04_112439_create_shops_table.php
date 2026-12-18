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
        Schema::create('shops', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('shop_owner_id'); // Foreign key for shop owner (from users table)
            $table->unsignedBigInteger('owner_id'); // Foreign key for authenticated user (from users table)
            $table->unsignedBigInteger('category_id'); // Foreign key for category (from categories table)
            $table->string('shop_name');
            $table->string('shop_no');
            $table->string('area');
            $table->string('city');
            $table->string('state');
            $table->string('district')->nullable();
            $table->string('country')->default('India');
            $table->string('zipcode');
            $table->string('shop_image')->nullable();
            $table->enum('shop_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('description')->nullable();
            $table->text('services')->nullable();
            $table->text('days')->nullable(); // Nullable column for storing days JSON or text

            // Open and Close columns for each day
            $table->time('mon_open')->nullable();
            $table->time('mon_close')->nullable();
            $table->time('tue_open')->nullable();
            $table->time('tue_close')->nullable();
            $table->time('wed_open')->nullable();
            $table->time('wed_close')->nullable();
            $table->time('thu_open')->nullable();
            $table->time('thu_close')->nullable();
            $table->time('fri_open')->nullable();
            $table->time('fri_close')->nullable();
            $table->time('sat_open')->nullable();
            $table->time('sat_close')->nullable();
            $table->time('sun_open')->nullable();
            $table->time('sun_close')->nullable();

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('shop_owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};

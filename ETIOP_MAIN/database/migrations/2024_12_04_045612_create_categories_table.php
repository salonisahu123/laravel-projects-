<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Primary key with auto-increment
            $table->string('category_name'); // Category name column
            $table->unsignedBigInteger('owner_id'); // Foreign key referencing users table
            $table->timestamps(); // created_at and updated_at columns with current timestamps

            // Setting up the foreign key constraint
            $table->foreign('owner_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade'); // Cascade delete when the related user is deleted
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}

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
        Schema::create('banners', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key

            $table->string('banner_name'); // Column for banner name
            $table->string('banner_doc');  // Column for banner document (you can adjust the type as needed)

            // Adding the foreign key for owner_id
            $table->foreignId('owner_id')
                  ->constrained('users')  // Reference the 'users' table
                  ->onDelete('cascade');   // Cascade delete when the associated user is deleted

            // Automatically adding created_at and updated_at with current timestamps
            $table->timestamps(0); // Using current timestamp precision (0 for seconds, adjust as needed)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};

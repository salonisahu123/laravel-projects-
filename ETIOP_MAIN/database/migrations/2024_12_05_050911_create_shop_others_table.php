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
        Schema::create('shop_others', function (Blueprint $table) {
            $table->id();
            // Foreign key for shop_id referencing shops table with cascading delete
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            // Column to store other images
            $table->string('other_image');
            // Timestamps for created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_others');
    }
};

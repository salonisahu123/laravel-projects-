<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_subcategories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_category_id')
                ->constrained('asset_categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name', 150);

            $table->string('slug', 180);

            $table->boolean('status')
                ->default(true);

            $table->timestamps();

            $table->unique([
                'asset_category_id',
                'name',
            ]);

            $table->unique([
                'asset_category_id',
                'slug',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_subcategories');
    }
};
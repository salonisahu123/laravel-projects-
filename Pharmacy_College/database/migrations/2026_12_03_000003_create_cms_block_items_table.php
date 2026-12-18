<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_block_items', function (Blueprint $table) {
            $table->id();
            $table->string('section', 50)->index();
            $table->string('group_key', 100)->nullable()->index();
            $table->string('group_label', 150)->nullable();
            $table->string('badge', 150)->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->text('image_url')->nullable();
            $table->string('color_variant', 50)->nullable();
            $table->string('action_label', 80)->nullable();
            $table->string('action_url')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_block_items');
    }
};

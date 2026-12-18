<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_category_id')->nullable();

            $table->string('name', 150);
            $table->string('slug', 150)->unique();

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->foreign('role_category_id')
                ->references('id')
                ->on('role_categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
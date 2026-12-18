<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            // roles.module_id -> platform_modules.id
            // Super Admin ke liye module_id NULL rahega
            $table->unsignedBigInteger('module_id')->nullable();

            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->foreign('module_id')
                ->references('id')
                ->on('platform_modules')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
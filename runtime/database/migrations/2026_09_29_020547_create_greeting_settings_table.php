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
        Schema::create('greeting_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable();
            $table->string('type'); // 'birthday', 'work_anniversary', 'wedding_anniversary'
            $table->boolean('is_enabled')->default(true);
            $table->boolean('send_to_managers')->default(false);
            $table->boolean('post_on_feed')->default(true);
            $table->string('subject')->nullable();
            $table->text('body')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('greeting_settings');
    }
};

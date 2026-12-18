<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('message_read_receipts')) {
            Schema::create('message_read_receipts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('message_id')->constrained('messages')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->timestamp('read_at')->useCurrent();
                $table->timestamps();

                $table->unique(['message_id', 'user_id']);
                $table->index(['user_id', 'read_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('message_read_receipts');
    }
};

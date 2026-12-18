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
        // 1. User Notifications & In-App Promotions
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('notif_code')->unique()->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('type')->default('PROMO'); // PROMO, ORDER, SAFETY, SYSTEM
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->string('action_url')->nullable();
            $table->timestamps();
        });

        // 2. User Customer Support Tickets
        Schema::create('user_support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('order_id')->nullable();
            $table->string('category');
            $table->text('description');
            $table->string('evidence_url')->nullable();
            $table->string('status')->default('Open'); // Open, In Progress, Resolved, Closed
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_support_tickets');
        Schema::dropIfExists('user_notifications');
    }
};

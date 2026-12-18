<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('college_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('type', 30)->index(); // task, lab, enquiry, ticket, notice, contact
            $table->string('source_key', 100)->nullable()->unique();
            $table->string('title');
            $table->string('message');
            $table->string('severity', 20)->default('info'); // danger, warning, info, primary, success
            $table->string('severity_label', 40)->default('New');
            $table->string('url')->default('/dashboard');
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('college_notifications');
    }
};

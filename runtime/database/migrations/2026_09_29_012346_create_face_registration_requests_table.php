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
        Schema::create('face_registration_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->nullable();
            $table->unsignedBigInteger('employee_id'); // Actually mapping to users.id based on existing pattern
            $table->longText('face_image');
            $table->string('status', 20)->default('Pending'); // Pending, Approved, Rejected
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->string('admin_remark')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            // Optionally add foreign keys if needed, but existing tables often don't enforce them rigidly, I'll stick to convention
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('face_registration_requests');
    }
};

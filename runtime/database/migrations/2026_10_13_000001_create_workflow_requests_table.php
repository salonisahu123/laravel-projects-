<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('workflow_requests')) {
            Schema::create('workflow_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->index();
                $table->unsignedBigInteger('workflow_id')->nullable()->index();
                $table->string('workflow_name')->nullable();
                $table->string('request_no', 50)->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('employee_id')->nullable()->index();
                $table->string('subject')->nullable();
                $table->text('description')->nullable();
                $table->json('details')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->decimal('amount', 12, 2)->nullable();
                $table->string('attachment')->nullable();
                $table->string('status', 30)->default('Open')->index(); // Open, Approved, Rejected, Cancelled
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('admin_remark')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_requests');
    }
};

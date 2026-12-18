<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // core
            $table->string('ticket_id')->unique()->nullable();
            $table->string('title')->nullable();
            $table->string('subject')->nullable();
            $table->longText('description')->nullable();
            $table->string('file')->nullable();

            // creator
            $table->unsignedBigInteger('auth_id')->nullable();
            $table->unsignedBigInteger('created_by_role')->nullable();

            // assignment
            $table->unsignedBigInteger('staff_id')->nullable();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->unsignedBigInteger('reassigned_to')->nullable();
            $table->text('reassign_reason')->nullable();

            // project & department
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();

            // type & priority
            $table->integer('ticket_creater_id')->nullable();
            $table->string('priority')->nullable();

            // contact
            $table->string('email')->nullable();
            $table->string('mobile_no')->nullable();

            // status flow
            $table->string('status')->default('pending');
            $table->enum('client_status', ['Pending', 'Accepted', 'Rejected'])->default('Pending');

            // chat / actions
            $table->text('close_reply')->nullable();
            $table->text('resolution_note')->nullable();
            $table->text('reopen_reason')->nullable();
            $table->text('hold_reason')->nullable();

            // activity
            $table->longText('activity_log')->nullable();

            // time tracking
            $table->timestamp('started_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->integer('response_time')->nullable();
            $table->integer('total_time')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('auth_id')->nullable();
        $table->unsignedBigInteger('company_id')->nullable();

        $table->string('title')->nullable();
        $table->string('related_to')->nullable();

        $table->unsignedBigInteger('project_id')->nullable();
        $table->unsignedBigInteger('assign_to')->nullable();
        $table->json('collaborator')->nullable();

        $table->string('status')->nullable();
        $table->unsignedBigInteger('label_id')->nullable();

        $table->date('from_date')->nullable();
        $table->date('to_date')->nullable();

        $table->timestamp('started_at')->nullable();
        $table->timestamp('paused_at')->nullable();
        $table->integer('total_time')->default(0);

        $table->text('reassign_remark')->nullable();
        $table->text('hold_remark')->nullable();
        $table->text('complete_remark')->nullable();

        $table->longText('description')->nullable();
        $table->string('file')->nullable();

        $table->timestamp('completed_at')->nullable();

        $table->timestamps();

        // FK
        $table->foreign('auth_id')->references('id')->on('users')->nullOnDelete();
        $table->foreign('company_id')->references('id')->on('users')->nullOnDelete();
        $table->foreign('assign_to')->references('id')->on('users')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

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
    Schema::create('portal_status_sync_logs', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('project_id');
        $table->string('portal_name', 50);

        $table->enum('sync_type', [
            'scheduled',
            'on_demand',
            'manual',
        ])->default('scheduled');

        $table->enum('sync_status', [
            'success',
            'failed',
            'skipped',
        ]);

        $table->string('portal_status')->nullable();
        $table->text('portal_remarks')->nullable();

        $table->longText('raw_response')->nullable();
        $table->text('error_message')->nullable();

        $table->unsignedBigInteger('synced_by')->nullable();
        $table->timestamp('synced_at');

        $table->timestamps();

        $table->index('project_id');
        $table->index('portal_name');
        $table->index('sync_status');
        $table->index('synced_at');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portal_status_sync_logs');
    }
};

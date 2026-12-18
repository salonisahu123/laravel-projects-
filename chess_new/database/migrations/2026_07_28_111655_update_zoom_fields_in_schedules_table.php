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
    Schema::table('schedules', function (Blueprint $table) {

        // Rename existing field
        $table->renameColumn('zoom_start_url', 'zoom_join_url');

        // New fields
      $table->string('zoom_meeting_id')->nullable()->after('zoom_join_url');

        $table->text('zoom_start_url')->nullable()->after('zoom_meeting_id');

        $table->text('zoom_recording_url')->nullable()->after('zoom_start_url');

        $table->string('zoom_recording_password')->nullable()->after('zoom_recording_url');

        $table->timestamp('zoom_recording_uploaded_at')->nullable()->after('zoom_recording_password');
    });
}
    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('schedules', function (Blueprint $table) {

        $table->dropColumn([
            'zoom_meeting_id',
            'zoom_start_url',
            'zoom_recording_url',
            'zoom_recording_password',
            'zoom_recording_uploaded_at'
        ]);

        $table->renameColumn('zoom_join_url', 'zoom_start_url');
    });
}
};

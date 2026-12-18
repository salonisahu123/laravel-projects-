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
    Schema::table('permissions', function (Blueprint $table) {
        $table->boolean('coach_schedule_view')->default(false);
        $table->boolean('coach_schedule_view_all')->default(false);
    });
}

    /**
     * Reverse the migrations.
     */
  public function down(): void
{
    Schema::table('permissions', function (Blueprint $table) {
        $table->dropColumn([
            'coach_schedule_view',
            'coach_schedule_view_all',
        ]);
    });
}
};

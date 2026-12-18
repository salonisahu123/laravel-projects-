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
        Schema::table('rides', function (Blueprint $table) {
            $table->string('scheduled_date_label')->nullable()->after('scheduled_at');
            $table->string('scheduled_time_slot', 50)->nullable()->after('scheduled_date_label');
            $table->boolean('advance_guarantee')->default(true)->after('scheduled_time_slot');
            $table->integer('driver_dispatch_minutes_before')->default(30)->after('advance_guarantee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->dropColumn([
                'scheduled_date_label',
                'scheduled_time_slot',
                'advance_guarantee',
                'driver_dispatch_minutes_before',
            ]);
        });
    }
};

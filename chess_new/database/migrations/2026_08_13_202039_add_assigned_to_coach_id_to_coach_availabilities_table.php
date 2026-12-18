<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coach_availabilities', function (Blueprint $table) {
            $table->unsignedBigInteger('assigned_to_coach_id')->nullable()->after('reason');
            $table->foreign('assigned_to_coach_id')->references('id')->on('coaches')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('coach_availabilities', function (Blueprint $table) {
            $table->dropForeign(['assigned_to_coach_id']);
            $table->dropColumn('assigned_to_coach_id');
        });
    }
};

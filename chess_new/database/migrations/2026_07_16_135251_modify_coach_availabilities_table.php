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
        Schema::table('coach_availabilities', function (Blueprint $table) {

           $table->date('date')->nullable()->after('coach_id');
            $table->string('reason')->nullable()->after('end_time');

            $table->dropColumn(['day', 'is_available']);
        });
    }

    public function down(): void
    {
        Schema::table('coach_availabilities', function (Blueprint $table) {

            $table->string('day');
            $table->boolean('is_available')->default(true);

            $table->dropColumn(['date', 'reason']);
        });
    }
};

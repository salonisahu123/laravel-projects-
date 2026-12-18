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
            if (! Schema::hasColumn('rides', 'fsm_state')) {
                $table->string('fsm_state', 50)->nullable()->index()->after('status');
            }
            if (! Schema::hasColumn('rides', 'accepted_at')) {
                $table->timestamp('accepted_at')->nullable()->after('fsm_state');
            }
            if (! Schema::hasColumn('rides', 'arrived_dropoff_at')) {
                $table->timestamp('arrived_dropoff_at')->nullable()->after('started_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            if (Schema::hasColumn('rides', 'fsm_state')) {
                $table->dropColumn('fsm_state');
            }
            if (Schema::hasColumn('rides', 'accepted_at')) {
                $table->dropColumn('accepted_at');
            }
            if (Schema::hasColumn('rides', 'arrived_dropoff_at')) {
                $table->dropColumn('arrived_dropoff_at');
            }
        });
    }
};

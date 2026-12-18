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
        Schema::table('cashout_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('cashout_requests', 'idempotency_key')) {
                $table->string('idempotency_key', 128)->nullable()->after('transfer_code');
            }
            if (! Schema::hasColumn('cashout_requests', 'request_hash')) {
                $table->string('request_hash', 64)->nullable()->after('idempotency_key');
            }
            if (! Schema::hasColumn('cashout_requests', 'response_payload')) {
                $table->text('response_payload')->nullable()->after('request_hash');
            }
            $table->unique(['driver_id', 'idempotency_key'], 'driver_cashout_idempotency_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cashout_requests', function (Blueprint $table) {
            $table->dropUnique('driver_cashout_idempotency_unique');
            $table->dropColumn(['idempotency_key', 'request_hash', 'response_payload']);
        });
    }
};


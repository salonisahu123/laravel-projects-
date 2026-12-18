<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Non-destructive migration adding KYC audit fields to bank_accounts.
     */
    public function up(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('bank_accounts', 'status')) {
                $table->string('status', 20)->default('pending')->after('is_verified');
            }
            if (! Schema::hasColumn('bank_accounts', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            if (! Schema::hasColumn('bank_accounts', 'actioned_by')) {
                $table->foreignId('actioned_by')->nullable()->after('rejection_reason')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('bank_accounts', 'actioned_at')) {
                $table->timestamp('actioned_at')->nullable()->after('actioned_by');
            }
        });

        // Preserve legacy verified records: mark any already-verified records as status='verified'
        DB::table('bank_accounts')->where('is_verified', true)->update(['status' => 'verified']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            if (Schema::hasColumn('bank_accounts', 'actioned_by')) {
                $table->dropForeign(['actioned_by']);
                $table->dropColumn('actioned_by');
            }
            if (Schema::hasColumn('bank_accounts', 'actioned_at')) {
                $table->dropColumn('actioned_at');
            }
            if (Schema::hasColumn('bank_accounts', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
            if (Schema::hasColumn('bank_accounts', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};


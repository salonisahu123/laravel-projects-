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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'wallet_balance')) {
                $table->decimal('wallet_balance', 10, 2)->default(0.00)->after('city');
            }
            if (! Schema::hasColumn('users', 'fcm_token')) {
                $table->text('fcm_token')->nullable()->after('wallet_balance');
            }
            if (! Schema::hasColumn('users', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable()->after('fcm_token');
            }
            if (! Schema::hasColumn('users', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            }
            if (! Schema::hasColumn('users', 'terms_agreed_at')) {
                $table->timestamp('terms_agreed_at')->nullable()->after('emergency_contact_phone');
            }
            if (! Schema::hasColumn('users', 'scheduled_deletion_at')) {
                $table->timestamp('scheduled_deletion_at')->nullable()->after('terms_agreed_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'city',
                'wallet_balance',
                'fcm_token',
                'emergency_contact_name',
                'emergency_contact_phone',
                'terms_agreed_at',
                'scheduled_deletion_at',
            ]);
        });
    }
};


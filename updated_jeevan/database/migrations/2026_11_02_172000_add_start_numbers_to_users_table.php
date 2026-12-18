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
            if (!Schema::hasColumn('users', 'donor_start_number')) {
                $table->unsignedBigInteger('donor_start_number')->nullable()->after('donor_id_prefix');
            }
            if (!Schema::hasColumn('users', 'patient_start_number')) {
                $table->unsignedBigInteger('patient_start_number')->nullable()->after('patient_id_prefix');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'donor_start_number')) {
                $table->dropColumn('donor_start_number');
            }
            if (Schema::hasColumn('users', 'patient_start_number')) {
                $table->dropColumn('patient_start_number');
            }
        });
    }
};

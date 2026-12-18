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
        if (Schema::hasTable('staff_details') && !Schema::hasColumn('staff_details', 'mutual_condition')) {
            Schema::table('staff_details', function (Blueprint $table) {
                $table->text('mutual_condition')->nullable()->after('emergency_contact_mobile');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('staff_details') && Schema::hasColumn('staff_details', 'mutual_condition')) {
            Schema::table('staff_details', function (Blueprint $table) {
                $table->dropColumn('mutual_condition');
            });
        }
    }
};

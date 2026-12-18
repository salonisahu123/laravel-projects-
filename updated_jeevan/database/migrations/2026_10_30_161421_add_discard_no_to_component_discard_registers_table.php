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
        Schema::table('component_discard_registers', function (Blueprint $table) {
            $table->unsignedBigInteger('discard_no')->nullable()->after('blood_bank_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('component_discard_registers', function (Blueprint $table) {
            $table->dropColumn('discard_no');
        });
    }
};

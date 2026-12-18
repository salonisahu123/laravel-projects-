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
        Schema::table('tds_returns', function (Blueprint $table) {
            $table->unsignedBigInteger('business_id')->nullable()->after('id');
            $table->dropUnique('tds_returns_quarter_unique');
            $table->unique(['business_id', 'financial_year', 'quarter'], 'tds_returns_biz_fy_quarter_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tds_returns', function (Blueprint $table) {
            $table->dropUnique('tds_returns_biz_fy_quarter_unique');
            $table->unique(['financial_year', 'quarter'], 'tds_returns_quarter_unique');
            $table->dropColumn('business_id');
        });
    }
};

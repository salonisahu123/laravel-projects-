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
        Schema::table('employee_separations', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_separations', 'business_id')) {
                $table->unsignedBigInteger('business_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('employee_separations', 'employee_id')) {
                $table->unsignedBigInteger('employee_id')->nullable()->after('business_id');
            }
            if (!Schema::hasColumn('employee_separations', 'exit_date')) {
                $table->date('exit_date')->nullable()->after('resignation_date');
            }
            if (!Schema::hasColumn('employee_separations', 'notice_period_days')) {
                $table->integer('notice_period_days')->default(0)->after('exit_date');
            }
            if (!Schema::hasColumn('employee_separations', 'exit_reason')) {
                $table->string('exit_reason')->nullable()->after('notice_period_days');
            }
            if (!Schema::hasColumn('employee_separations', 'exit_reason_id')) {
                $table->unsignedBigInteger('exit_reason_id')->nullable()->after('exit_reason');
            }
            if (!Schema::hasColumn('employee_separations', 'retention_attempted')) {
                $table->boolean('retention_attempted')->default(false)->after('exit_reason_id');
            }
            if (!Schema::hasColumn('employee_separations', 'status')) {
                $table->string('status')->default('Pending')->after('retention_attempted');
            }
            if (!Schema::hasColumn('employee_separations', 'remarks')) {
                $table->text('remarks')->nullable()->after('status');
            }
            if (!Schema::hasColumn('employee_separations', 'initiated_by')) {
                $table->unsignedBigInteger('initiated_by')->nullable()->after('remarks');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_separations', function (Blueprint $table) {
            $table->dropColumn([
                'business_id',
                'employee_id',
                'exit_date',
                'notice_period_days',
                'exit_reason',
                'exit_reason_id',
                'retention_attempted',
                'status',
                'remarks',
                'initiated_by'
            ]);
        });
    }
};

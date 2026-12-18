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
        Schema::table('project_test_cases', function (Blueprint $table) {
            if (!Schema::hasColumn('project_test_cases', 'assigned_to')) {
                $table->unsignedBigInteger('assigned_to')->nullable()->after('module_id');
            }
            if (!Schema::hasColumn('project_test_cases', 'testing_type')) {
                $table->string('testing_type', 50)->default('functional')->after('test_case_code');
            }
            if (!Schema::hasColumn('project_test_cases', 'execution_type')) {
                $table->string('execution_type', 30)->default('manual')->after('testing_type');
            }
            if (!Schema::hasColumn('project_test_cases', 'priority')) {
                $table->string('priority', 20)->default('medium')->after('execution_type');
            }
            if (!Schema::hasColumn('project_test_cases', 'severity')) {
                $table->string('severity', 20)->default('medium')->after('priority');
            }
            if (!Schema::hasColumn('project_test_cases', 'deadline')) {
                $table->date('deadline')->nullable()->after('severity');
            }
            if (!Schema::hasColumn('project_test_cases', 'defect_notes')) {
                $table->text('defect_notes')->nullable()->after('actual_result');
            }
            if (!Schema::hasColumn('project_test_cases', 'defect_severity')) {
                $table->string('defect_severity', 20)->nullable()->after('defect_notes');
            }
            if (!Schema::hasColumn('project_test_cases', 'attachment')) {
                $table->string('attachment', 255)->nullable()->after('defect_severity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_test_cases', function (Blueprint $table) {
            $columns = [
                'assigned_to',
                'testing_type',
                'execution_type',
                'priority',
                'severity',
                'deadline',
                'defect_notes',
                'defect_severity',
                'attachment'
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('project_test_cases', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

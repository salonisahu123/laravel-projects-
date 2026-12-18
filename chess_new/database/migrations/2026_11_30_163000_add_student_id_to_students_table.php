<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('students')) {
            if (!Schema::hasColumn('students', 'student_id')) {
                Schema::table('students', function (Blueprint $table) {
                    $table->string('student_id', 50)->nullable()->unique()->after('id');
                });
            }

            // Backfill existing students with VCA0001, VCA0002, etc. ordered by id asc
            $existingStudents = DB::table('students')
                ->whereNull('student_id')
                ->orWhere('student_id', '')
                ->orderBy('id', 'asc')
                ->get();

            $sequence = 1;
            foreach ($existingStudents as $student) {
                // Ensure unique VCA code
                do {
                    $vcaId = 'VCA' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
                    $alreadyUsed = DB::table('students')->where('student_id', $vcaId)->exists();
                    if ($alreadyUsed) {
                        $sequence++;
                    }
                } while ($alreadyUsed);

                DB::table('students')->where('id', $student->id)->update([
                    'student_id' => $vcaId
                ]);

                $sequence++;
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'student_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropUnique(['student_id']);
                $table->dropColumn('student_id');
            });
        }
    }
};

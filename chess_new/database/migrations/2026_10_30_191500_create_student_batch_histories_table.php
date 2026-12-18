<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('student_batch_histories')) {
            Schema::create('student_batch_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('batch_id')->index();
                $table->dateTime('assigned_at');
                $table->dateTime('removed_at')->nullable();
                $table->timestamps();
            });
        }

        // Backfill existing students who already have a batch assigned
        $students = DB::table('students')->whereNotNull('batch_id')->get();
        foreach ($students as $student) {
            $exists = DB::table('student_batch_histories')
                ->where('student_id', $student->id)
                ->where('batch_id', $student->batch_id)
                ->exists();

            if (!$exists) {
                $assignedAt = !empty($student->date_of_joining)
                    ? Carbon::parse($student->date_of_joining)->startOfDay()
                    : ($student->created_at ? Carbon::parse($student->created_at) : now());

                DB::table('student_batch_histories')->insert([
                    'student_id'  => $student->id,
                    'batch_id'    => $student->batch_id,
                    'assigned_at' => $assignedAt,
                    'removed_at'  => null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_batch_histories');
    }
};


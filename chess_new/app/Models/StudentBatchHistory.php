<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentBatchHistory extends Model
{
    protected $table = 'student_batch_histories';

    protected $fillable = [
        'student_id',
        'batch_id',
        'assigned_at',
        'removed_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'removed_at'  => 'datetime',
    ];

    protected static bool $tableVerified = false;

    /**
     * Ensure the student_batch_histories table exists and is backfilled for existing students.
     */
    public static function ensureTableExists(): void
    {
        if (static::$tableVerified) {
            return;
        }

        try {
            if (!Schema::hasTable('student_batch_histories')) {
                Schema::create('student_batch_histories', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('student_id')->index();
                    $table->unsignedBigInteger('batch_id')->index();
                    $table->dateTime('assigned_at');
                    $table->dateTime('removed_at')->nullable();
                    $table->timestamps();
                });

                $students = DB::table('students')->whereNotNull('batch_id')->get();
                foreach ($students as $student) {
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

            static::$tableVerified = true;
        } catch (\Throwable $e) {
            // Ignore schema check errors if DB is temporarily unreachable
        }
    }

    /**
     * Record initial batch assignment or batch change for a student.
     */
    public static function recordBatchChange(
        Student $student,
        ?int $oldBatchId,
        ?int $newBatchId,
        bool $isNewStudent = false,
        ?string $oldJoiningDate = null
    ): void {
        static::ensureTableExists();

        $now = now();

        if ($isNewStudent) {
            if ($newBatchId) {
                $assignedAt = !empty($student->date_of_joining)
                    ? Carbon::parse($student->date_of_joining)->startOfDay()
                    : $now;

                static::create([
                    'student_id'  => $student->id,
                    'batch_id'    => $newBatchId,
                    'assigned_at' => $assignedAt,
                    'removed_at'  => null,
                ]);
            }
            return;
        }

        // For an existing student: ensure their previous batch is recorded if no history exists yet
        $hasAnyHistory = static::where('student_id', $student->id)->exists();
        if (!$hasAnyHistory && $oldBatchId) {
            $initialDate = $oldJoiningDate ?: $student->date_of_joining;
            $initialAssignedAt = !empty($initialDate)
                ? Carbon::parse($initialDate)->startOfDay()
                : ($student->created_at ? Carbon::parse($student->created_at) : $now);

            static::create([
                'student_id'  => $student->id,
                'batch_id'    => $oldBatchId,
                'assigned_at' => $initialAssignedAt,
                'removed_at'  => null,
            ]);
        }

        // If batch changed from Old Batch to New Batch (or unassigned)
        if ((int) $oldBatchId !== (int) $newBatchId) {
            // Close any currently open batch history records at current timestamp
            static::where('student_id', $student->id)
                ->whereNull('removed_at')
                ->update([
                    'removed_at' => $now,
                    'updated_at' => $now,
                ]);

            // Start new batch history from current timestamp
            if ($newBatchId) {
                static::create([
                    'student_id'  => $student->id,
                    'batch_id'    => $newBatchId,
                    'assigned_at' => $now,
                    'removed_at'  => null,
                ]);
            }
        } elseif ($newBatchId) {
            // Batch did not change: make sure an active record exists
            $activeRecord = static::where('student_id', $student->id)
                ->where('batch_id', $newBatchId)
                ->whereNull('removed_at')
                ->first();

            if (!$activeRecord) {
                $assignedAt = !empty($student->date_of_joining)
                    ? Carbon::parse($student->date_of_joining)->startOfDay()
                    : ($student->created_at ? Carbon::parse($student->created_at) : $now);

                static::create([
                    'student_id'  => $student->id,
                    'batch_id'    => $newBatchId,
                    'assigned_at' => $assignedAt,
                    'removed_at'  => null,
                ]);
            } else {
                // If student has never changed batches (only 1 history record) and date_of_joining was updated
                $totalRecords = static::where('student_id', $student->id)->count();
                if ($totalRecords === 1 && !empty($student->date_of_joining) && $oldJoiningDate !== $student->date_of_joining) {
                    $activeRecord->update([
                        'assigned_at' => Carbon::parse($student->date_of_joining)->startOfDay(),
                    ]);
                }
            }
        }
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}


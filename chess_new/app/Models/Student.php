<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Attendance;
use App\Models\Batch;
use App\Models\StudentBatchHistory;
use App\Models\StudentStatusHistory;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'name',
        'parent_name',
        'dob',
        'age',
        'email',
        'address',
        'phone_no',
        'batch_id',
        'user_id',
        'status',
        'stu_coordinator_name',
        'stu_coordinator_number',
        'auth_id',
        'level',
        'date_of_joining',
        'allow_past_recordings',
        'allowed_recording_ids'
    ];

    protected $casts = [
        'allowed_recording_ids' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($student) {
            if (empty($student->student_id)) {
                $student->student_id = static::generateNextStudentId();
            }
        });
    }

    /**
     * Generate the next sequential student ID formatted as VCA0001, VCA0002, etc.
     */
    public static function generateNextStudentId(): string
    {
        $latestIds = static::whereNotNull('student_id')
            ->where('student_id', 'LIKE', 'VCA%')
            ->pluck('student_id');

        $maxNumber = 0;
        foreach ($latestIds as $code) {
            if (preg_match('/^VCA(\d+)$/i', $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = $maxNumber + 1;

        do {
            $candidate = 'VCA' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = static::where('student_id', $candidate)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $candidate;
    }

    public function getVcaIdAttribute(): ?string
    {
        return $this->student_id;
    }
    
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(StudentStatusHistory::class);
    }

    public function batchHistories()
    {
        return $this->hasMany(StudentBatchHistory::class, 'student_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'id');
    }

    /**
     * Return sanitized integer array of explicitly allowed recording schedule IDs.
     */
    public function getNormalizedAllowedRecordingIds(): array
    {
        $raw = is_array($this->allowed_recording_ids)
            ? $this->allowed_recording_ids
            : json_decode($this->allowed_recording_ids ?? '[]', true);

        if (!is_array($raw)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $raw))));
    }

    /**
     * Apply the student's recording visibility rules onto a query on `schedules`:
     * 1. Any schedule ID explicitly marked in `allowed_recording_ids` (from old or current batches).
     * 2. Completed classes from each batch the student belonged to (`student_batch_histories`),
     *    bounded between `assigned_at` and `removed_at` (or ongoing if `removed_at` is null),
     *    excluding periods where the student was on hold/inactive.
     */
    public function applyAccessibleRecordingsFilter($query, bool $requireRecordingUrl = true)
    {
        StudentBatchHistory::ensureTableExists();

        $allowedRecordingIds = $this->getNormalizedAllowedRecordingIds();

        $batchHistories = StudentBatchHistory::where('student_id', $this->id)
            ->orderBy('assigned_at', 'asc')
            ->get();

        // Fallback if student has batch_id but no history rows yet
        if ($batchHistories->isEmpty() && $this->batch_id) {
            $fallbackAssignedAt = !empty($this->date_of_joining)
                ? Carbon::parse($this->date_of_joining)->startOfDay()
                : ($this->created_at ? Carbon::parse($this->created_at) : now()->startOfDay());

            $batchHistories = collect([
                new StudentBatchHistory([
                    'student_id'  => $this->id,
                    'batch_id'    => $this->batch_id,
                    'assigned_at' => $fallbackAssignedAt,
                    'removed_at'  => null,
                ]),
            ]);
        }

        // If student has neither allowed recordings nor any batch history, return empty
        if (empty($allowedRecordingIds) && $batchHistories->isEmpty()) {
            $query->whereRaw('1 = 0');
            return $query;
        }

        $statusHistories = StudentStatusHistory::where('student_id', $this->id)
            ->orderBy('created_at', 'asc')
            ->get();

        if ($requireRecordingUrl) {
            $query->whereNotNull('schedules.zoom_recording_url')
                  ->where('schedules.zoom_recording_url', '!=', '');
        }

        $allowPastRecordings = (bool) $this->allow_past_recordings;

        $query->where(function ($outer) use ($allowedRecordingIds, $batchHistories, $statusHistories, $allowPastRecordings) {
            // 1. Explicitly marked old recordings (always visible)
            if (!empty($allowedRecordingIds)) {
                $outer->orWhereIn('schedules.id', $allowedRecordingIds);
            }

            // 2. Batch membership windows (old batches from join -> change, current batch from change -> present)
            foreach ($batchHistories as $bhIndex => $bh) {
                $outer->orWhere(function ($sub) use ($bh, $bhIndex, $statusHistories, $allowPastRecordings) {
                    $sub->where('schedules.batch_id', $bh->batch_id)
                        ->where('schedules.status', 'completed');

                    // Start boundary: assigned_at (unless allow_past_recordings is enabled on initial batch)
                    if (!($allowPastRecordings && $bhIndex === 0) && $bh->assigned_at) {
                        $fromDt = Carbon::parse($bh->assigned_at);
                        $fromDate = $fromDt->toDateString();
                        $fromTime = $fromDt->format('H:i:s');

                        if ($fromTime === '00:00:00') {
                            $sub->whereDate('schedules.schedule_date', '>=', $fromDate);
                        } else {
                            $sub->where(function ($timeQ) use ($fromDate, $fromTime, $fromDt) {
                                $timeQ->whereDate('schedules.schedule_date', '>', $fromDate)
                                      ->orWhere(function ($sameDay) use ($fromDate, $fromTime, $fromDt) {
                                          $sameDay->whereDate('schedules.schedule_date', '=', $fromDate)
                                                  ->where(function ($t) use ($fromTime, $fromDt) {
                                                      $t->whereTime('schedules.schedule_time', '>=', $fromTime)
                                                        ->orWhere('schedules.zoom_recording_uploaded_at', '>=', $fromDt->toDateTimeString());
                                                  });
                                      });
                            });
                        }
                    }

                    // End boundary: removed_at (when student was moved out of this old batch)
                    if ($bh->removed_at) {
                        $toDt = Carbon::parse($bh->removed_at);
                        $toDate = $toDt->toDateString();
                        $toTime = $toDt->format('H:i:s');

                        $sub->where(function ($timeQ) use ($toDate, $toTime, $toDt) {
                            $timeQ->whereDate('schedules.schedule_date', '<', $toDate)
                                  ->orWhere(function ($sameDay) use ($toDate, $toTime, $toDt) {
                                      $sameDay->whereDate('schedules.schedule_date', '=', $toDate)
                                              ->where(function ($t) use ($toTime, $toDt) {
                                                  $t->whereTime('schedules.schedule_time', '<=', $toTime)
                                                    ->orWhere('schedules.zoom_recording_uploaded_at', '<=', $toDt->toDateTimeString());
                                              });
                                  });
                        });
                    }

                    // Exclude hold/inactive periods
                    $currentGapStart = null;
                    foreach ($statusHistories as $history) {
                        if (in_array($history->current_status, ['hold', 'inactive'])) {
                            if ($currentGapStart === null) {
                                $currentGapStart = $history->created_at;
                            }
                        } elseif ($history->current_status === 'active') {
                            if ($currentGapStart !== null) {
                                $sub->where(function ($q) use ($currentGapStart, $history) {
                                    $q->whereDate('schedules.schedule_date', '<', $currentGapStart)
                                      ->orWhereDate('schedules.schedule_date', '>=', $history->created_at);
                                });
                                $currentGapStart = null;
                            }
                        }
                    }

                    if ($currentGapStart !== null) {
                        $sub->whereDate('schedules.schedule_date', '<', $currentGapStart);
                    }
                });
            }
        });

        return $query;
    }

    /**
     * Get all batch membership windows for this student (with fallback to current batch_id).
     */
    public function getEffectiveBatchHistories()
    {
        StudentBatchHistory::ensureTableExists();

        $batchHistories = StudentBatchHistory::where('student_id', $this->id)
            ->orderBy('assigned_at', 'asc')
            ->get();

        if ($batchHistories->isEmpty() && $this->batch_id) {
            $fallbackAssignedAt = !empty($this->date_of_joining)
                ? Carbon::parse($this->date_of_joining)->startOfDay()
                : ($this->created_at ? Carbon::parse($this->created_at) : now()->startOfDay());

            $batchHistories = collect([
                new StudentBatchHistory([
                    'student_id'  => $this->id,
                    'batch_id'    => $this->batch_id,
                    'assigned_at' => $fallbackAssignedAt,
                    'removed_at'  => null,
                ]),
            ]);
        }

        return $batchHistories;
    }

    /**
     * Filter a query on `schedules` or `assignments` across the student's batch history windows
     * (from assigned_at to removed_at for previous batches, and from assigned_at onwards for current batch),
     * while excluding periods where the student was on hold or inactive.
     */
    public function applyBatchHistoryWindowFilter(
        $query,
        string $table = 'schedules',
        string $dateCol = 'schedule_date',
        ?string $timeCol = 'schedule_time'
    ) {
        $batchHistories = $this->getEffectiveBatchHistories();

        if ($batchHistories->isEmpty()) {
            $query->whereRaw('1 = 0');
            return $query;
        }

        $statusHistories = StudentStatusHistory::where('student_id', $this->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $qualifiedBatchCol = "{$table}.batch_id";
        $qualifiedDateCol  = "{$table}.{$dateCol}";
        $qualifiedTimeCol  = $timeCol ? "{$table}.{$timeCol}" : null;

        $query->where(function ($outer) use ($batchHistories, $statusHistories, $qualifiedBatchCol, $qualifiedDateCol, $qualifiedTimeCol) {
            foreach ($batchHistories as $bh) {
                $outer->orWhere(function ($sub) use ($bh, $statusHistories, $qualifiedBatchCol, $qualifiedDateCol, $qualifiedTimeCol) {
                    $sub->where($qualifiedBatchCol, $bh->batch_id);

                    // Start boundary: assigned_at
                    if ($bh->assigned_at) {
                        $fromDt   = Carbon::parse($bh->assigned_at);
                        $fromDate = $fromDt->toDateString();
                        $fromTime = $fromDt->format('H:i:s');

                        if ($fromTime === '00:00:00' || !$qualifiedTimeCol) {
                            $sub->whereDate($qualifiedDateCol, '>=', $fromDate);
                        } else {
                            $sub->where(function ($timeQ) use ($qualifiedDateCol, $qualifiedTimeCol, $fromDate, $fromTime) {
                                $timeQ->whereDate($qualifiedDateCol, '>', $fromDate)
                                      ->orWhere(function ($sameDay) use ($qualifiedDateCol, $qualifiedTimeCol, $fromDate, $fromTime) {
                                          $sameDay->whereDate($qualifiedDateCol, '=', $fromDate)
                                                  ->whereTime($qualifiedTimeCol, '>=', $fromTime);
                                      });
                            });
                        }
                    }

                    // End boundary: removed_at
                    if ($bh->removed_at) {
                        $toDt   = Carbon::parse($bh->removed_at);
                        $toDate = $toDt->toDateString();
                        $toTime = $toDt->format('H:i:s');

                        if (!$qualifiedTimeCol) {
                            $sub->whereDate($qualifiedDateCol, '<=', $toDate);
                        } else {
                            $sub->where(function ($timeQ) use ($qualifiedDateCol, $qualifiedTimeCol, $toDate, $toTime) {
                                $timeQ->whereDate($qualifiedDateCol, '<', $toDate)
                                      ->orWhere(function ($sameDay) use ($qualifiedDateCol, $qualifiedTimeCol, $toDate, $toTime) {
                                          $sameDay->whereDate($qualifiedDateCol, '=', $toDate)
                                                  ->whereTime($qualifiedTimeCol, '<=', $toTime);
                                      });
                            });
                        }
                    }

                    // Exclude hold/inactive periods
                    $currentGapStart = null;
                    foreach ($statusHistories as $history) {
                        if (in_array($history->current_status, ['hold', 'inactive'])) {
                            if ($currentGapStart === null) {
                                $currentGapStart = $history->created_at;
                            }
                        } elseif ($history->current_status === 'active') {
                            if ($currentGapStart !== null) {
                                $sub->where(function ($q) use ($qualifiedDateCol, $currentGapStart, $history) {
                                    $q->whereDate($qualifiedDateCol, '<', $currentGapStart)
                                      ->orWhereDate($qualifiedDateCol, '>=', $history->created_at);
                                });
                                $currentGapStart = null;
                            }
                        }
                    }

                    if ($currentGapStart !== null) {
                        $sub->whereDate($qualifiedDateCol, '<', $currentGapStart);
                    }
                });
            }
        });

        return $query;
    }

    /**
     * Filter a query on `schedules` for ONLY the student's current active batch,
     * starting from when the current batch was assigned (`assigned_at`) onwards,
     * while excluding periods where the student was on hold or inactive.
     */
    public function applyCurrentBatchWindowFilter(
        $query,
        string $table = 'schedules',
        string $dateCol = 'schedule_date',
        ?string $timeCol = 'schedule_time'
    ) {
        if (!$this->batch_id) {
            $query->whereRaw('1 = 0');
            return $query;
        }

        StudentBatchHistory::ensureTableExists();

        $activeHistory = StudentBatchHistory::where('student_id', $this->id)
            ->where('batch_id', $this->batch_id)
            ->whereNull('removed_at')
            ->latest('assigned_at')
            ->first();

        $assignedAt = ($activeHistory && $activeHistory->assigned_at)
            ? Carbon::parse($activeHistory->assigned_at)
            : (!empty($this->date_of_joining)
                ? Carbon::parse($this->date_of_joining)->startOfDay()
                : ($this->created_at ? Carbon::parse($this->created_at) : now()->startOfDay()));

        $qualifiedBatchCol = "{$table}.batch_id";
        $qualifiedDateCol  = "{$table}.{$dateCol}";
        $qualifiedTimeCol  = $timeCol ? "{$table}.{$timeCol}" : null;

        $query->where($qualifiedBatchCol, $this->batch_id);

        $fromDate = $assignedAt->toDateString();
        $fromTime = $assignedAt->format('H:i:s');

        if ($fromTime === '00:00:00' || !$qualifiedTimeCol) {
            $query->whereDate($qualifiedDateCol, '>=', $fromDate);
        } else {
            $query->where(function ($timeQ) use ($qualifiedDateCol, $qualifiedTimeCol, $fromDate, $fromTime) {
                $timeQ->whereDate($qualifiedDateCol, '>', $fromDate)
                      ->orWhere(function ($sameDay) use ($qualifiedDateCol, $qualifiedTimeCol, $fromDate, $fromTime) {
                          $sameDay->whereDate($qualifiedDateCol, '=', $fromDate)
                                  ->whereTime($qualifiedTimeCol, '>=', $fromTime);
                      });
            });
        }

        // Exclude hold/inactive periods
        $statusHistories = StudentStatusHistory::where('student_id', $this->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $currentGapStart = null;
        foreach ($statusHistories as $history) {
            if (in_array($history->current_status, ['hold', 'inactive'])) {
                if ($currentGapStart === null) {
                    $currentGapStart = $history->created_at;
                }
            } elseif ($history->current_status === 'active') {
                if ($currentGapStart !== null) {
                    $query->where(function ($q) use ($qualifiedDateCol, $currentGapStart, $history) {
                        $q->whereDate($qualifiedDateCol, '<', $currentGapStart)
                          ->orWhereDate($qualifiedDateCol, '>=', $history->created_at);
                    });
                    $currentGapStart = null;
                }
            }
        }

        if ($currentGapStart !== null) {
            $query->whereDate($qualifiedDateCol, '<', $currentGapStart);
        }

        return $query;
    }

    /**
     * Check whether the student can access/play a specific Schedule recording.
     */
    public function canAccessScheduleRecording(Schedule $schedule): bool
    {
        if (in_array($this->status, ['inactive', 'hold'])) {
            return false;
        }

        $query = Schedule::where('schedules.id', $schedule->id);
        $this->applyAccessibleRecordingsFilter($query, true);

        return $query->exists();
    }
}


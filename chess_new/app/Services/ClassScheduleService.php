<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Coach;
use App\Models\CoachClass;
use App\Models\Schedule;
use App\Services\ZoomService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClassScheduleService
{
    protected ?ZoomService $zoomService = null;

    public function __construct(?ZoomService $zoomService = null)
    {
        $this->zoomService = $zoomService ?? new ZoomService();
    }

    /**
     * Map of 3-letter day abbreviations to Carbon/PHP day-of-week numbers (0 = Sun, 6 = Sat).
     */
    protected array $dayMap = [
        'Sun' => 0,
        'Mon' => 1,
        'Tue' => 2,
        'Wed' => 3,
        'Thu' => 4,
        'Fri' => 5,
        'Sat' => 6,
    ];

    /**
     * Synchronize and auto-generate schedules for a specific batch.
     * Updates coach assignments, timings, and names for existing upcoming schedules,
     * cleans up orphan unstarted classes if days were removed,
     * and generates missing future classes (up to 30 days ahead) with Zoom sync.
     *
     * @param int|Batch $batch
     * @return array Results summary ['batch_id' => int, 'generated' => int, 'updated' => int, 'removed_orphans' => int]
     */
    public function syncBatch($batch): array
    {
        if (is_numeric($batch)) {
            $batch = Batch::with('schedules')->find($batch);
        } elseif ($batch instanceof Batch) {
            $batch->loadMissing('schedules');
        }

        if (!$batch) {
            return ['batch_id' => null, 'generated' => 0, 'updated' => 0, 'removed_orphans' => 0, 'message' => 'Batch not found'];
        }

        $now = Carbon::now();
        $generatedCount = 0;
        $updatedCount = 0;
        $removedOrphans = 0;

        // 1. Resolve active approved coach(es) assigned to this batch
        $batchCoaches = DB::table('coach_batches')
            ->join('coaches', 'coach_batches.coach_id', '=', 'coaches.id')
            ->join('users', 'coaches.user_id', '=', 'users.id')
            ->where('coach_batches.batch_id', $batch->id)
            ->where(function ($q) {
                $q->where('coaches.status', 'Approved')
                  ->orWhere('coaches.status', 'approved');
            })
            ->where(function ($q) {
                $q->whereNull('users.status')
                  ->orWhere('users.status', '!=', 'inactive');
            })
            ->select('coaches.id as coach_id', 'coaches.user_id as user_id')
            ->get();

        $primaryCoachUserId = $batchCoaches->first()?->user_id ?? null;

        // Do not auto-generate classes for a batch until at least one active approved coach is assigned
        if ($batchCoaches->isEmpty()) {
            return [
                'batch_id' => $batch->id,
                'generated' => 0,
                'updated' => 0,
                'removed_orphans' => 0,
                'message' => 'Skipped: No active approved coach assigned to this batch yet.',
            ];
        }

        // 2. Build candidate slots for the next 30 days based on active BatchSchedule rows
        $candidateClasses = [];
        $activeSlotKeys = []; // Format: Y-m-d_H:i

        foreach ($batch->schedules as $sched) {
            $targetDow = $this->dayMap[$sched->day] ?? null;
            if ($targetDow === null) {
                continue;
            }

            for ($i = 0; $i < 30; $i++) {
                $candidateDate = $now->copy()->addDays($i)->startOfDay();
                if ($candidateDate->dayOfWeek != $targetDow) {
                    continue;
                }

                if ($candidateDate->greaterThanOrEqualTo($now->copy()->startOfDay())) {
                    $timeFormatted = date('H:i', strtotime($sched->start_time));
                    $slotKey = $candidateDate->format('Y-m-d') . '_' . $timeFormatted;
                    $activeSlotKeys[$slotKey] = true;

                    $candidateClasses[] = [
                        'date' => $candidateDate->format('Y-m-d'),
                        'time' => $sched->start_time,
                        'sched' => $sched,
                        'slotKey' => $slotKey,
                    ];
                }
            }
        }

        // Sort candidates chronologically
        usort($candidateClasses, function ($a, $b) {
            $dtA = Carbon::parse($a['date'] . ' ' . $a['time']);
            $dtB = Carbon::parse($b['date'] . ' ' . $b['time']);
            return $dtA <=> $dtB;
        });

        // 3. Inspect existing upcoming schedules for this batch (pending & not started)
        $existingUpcoming = Schedule::where('batch_id', $batch->id)
            ->where('schedule_date', '>=', $now->format('Y-m-d'))
            ->where('status', 'pending')
            ->where('is_started', false)
            ->get();

        // Check for orphaned auto-scheduled classes whose days were removed from batch
        if (!empty($candidateClasses)) {
            $candidateDatesMap = array_flip(array_column($candidateClasses, 'date'));

            foreach ($existingUpcoming as $existing) {
                if ($existing->manual_rescheduled_from) {
                    continue;
                }

                // Do not delete manual special classes (prefixed with 'adm-class-')
                if (str_starts_with($existing->class_name ?? '', 'adm-class-')) {
                    continue;
                }

                $schedDate = Carbon::parse($existing->schedule_date)->format('Y-m-d');

                if (!isset($candidateDatesMap[$schedDate])) {
                    // This day is no longer in batch's active recurring schedule days
                    try {
                        if ($existing->zoom_meeting_id) {
                            $this->zoomService->deleteMeeting($existing->zoom_meeting_id);
                        }
                    } catch (\Throwable $e) {
                        // ignore zoom delete failure
                    }

                    if ($existing->class_id) {
                        CoachClass::where('id', $existing->class_id)->delete();
                    }
                    $existing->delete();
                    $removedOrphans++;
                }
            }
        }

        $manuallyRescheduledFrom = Schedule::where('batch_id', $batch->id)
            ->whereNotNull('manual_rescheduled_from')
            ->pluck('manual_rescheduled_from')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->all();

        // 4. Iterate over candidates and either update existing or generate new
        foreach ($candidateClasses as $candidate) {
            $candidateDate = Carbon::parse($candidate['date'])->startOfDay();
            $sched = $candidate['sched'];
            $classDateTime = Carbon::parse($candidate['date'] . ' ' . $candidate['time']);

            // A manually moved occurrence replaces its original recurring slot.
            if (in_array($candidateDate->format('Y-m-d'), $manuallyRescheduledFrom, true)) {
                continue;
            }

            // Resolve assigned coach considering unavailability & substitutes
            $assignedCoachId = null;

            foreach ($batchCoaches as $bc) {
                $unavailability = DB::table('coach_availabilities')
                    ->where('coach_id', $bc->coach_id)
                    ->whereDate('date', $candidateDate->format('Y-m-d'))
                    ->where('start_time', '<=', $sched->start_time)
                    ->where('end_time', '>=', $sched->start_time)
                    ->first();

                if (!$unavailability) {
                    $assignedCoachId = $bc->user_id;
                    break;
                } elseif ($unavailability->assigned_to_coach_id) {
                    $assignedCoachUserId = DB::table('coaches')
                        ->where('id', $unavailability->assigned_to_coach_id)
                        ->value('user_id');

                    if ($assignedCoachUserId) {
                        $assignedCoachId = $assignedCoachUserId;
                        break;
                    }
                }
            }

            if (!$assignedCoachId) {
                $assignedCoachId = $primaryCoachUserId;
            }

            // Check if schedule already exists for this exact date & batch
            $existingSchedule = Schedule::where('batch_id', $batch->id)
                ->whereDate('schedule_date', $candidateDate->format('Y-m-d'))
                ->where('status', '!=', 'admin_cancelled')
                ->where('status', '!=', 'cancelled_by_coach')
                ->where('status', '!=', 'cancelled_by_student')
                ->first();

            if ($existingSchedule) {
                if ($existingSchedule->manual_rescheduled_from) {
                    continue;
                }

                // If it's already started or completed, don't alter it
                if ($existingSchedule->is_started || $existingSchedule->status === 'completed') {
                    continue;
                }

                $needsUpdate = false;
                $updateData = [];

                // Update coach if changed (and recreate Zoom meeting under the new coach's host_email)
                $zoomRecreated = false;
                if ($assignedCoachId && $existingSchedule->user_id != $assignedCoachId) {
                    $updateData['user_id'] = $assignedCoachId;
                    $needsUpdate = true;

                    if ($existingSchedule->class_id) {
                        CoachClass::where('id', $existingSchedule->class_id)
                            ->update(['user_id' => $assignedCoachId]);
                    }

                    $targetTime = $updateData['schedule_time'] ?? $existingSchedule->schedule_time;
                    $zoomData = $this->recreateZoomMeetingForCoach($existingSchedule, (int) $assignedCoachId, $targetTime);
                    $updateData = array_merge($updateData, $zoomData);
                    $zoomRecreated = !empty($zoomData['zoom_meeting_id']);
                }

                // Update batch name if batch was renamed
                if ($existingSchedule->batch_name !== $batch->batch_name) {
                    $updateData['batch_name'] = $batch->batch_name;
                    $needsUpdate = true;
                }

                // Update time if changed
                if (date('H:i', strtotime($existingSchedule->schedule_time)) !== date('H:i', strtotime($sched->start_time))) {
                    $updateData['schedule_time'] = $sched->start_time;
                    $needsUpdate = true;

                    // Sync time with CoachClass
                    if ($existingSchedule->class_id) {
                        CoachClass::where('id', $existingSchedule->class_id)
                            ->update(['class_time' => $sched->start_time]);
                    }

                    // Sync time with Zoom (skip if we already recreated the meeting with the new time)
                    $meetingIdToUpdate = $updateData['zoom_meeting_id'] ?? $existingSchedule->zoom_meeting_id;
                    if (!$zoomRecreated && $meetingIdToUpdate) {
                        try {
                            $this->zoomService->updateMeeting($meetingIdToUpdate, [
                                'topic' => $existingSchedule->class_name,
                                'start_time' => $classDateTime->format('Y-m-d\TH:i:s'),
                                'duration' => 60,
                            ]);
                        } catch (\Throwable $e) {
                            Log::warning("Failed to update Zoom meeting time for schedule #{$existingSchedule->id}: " . $e->getMessage());
                        }
                    }
                }

                // If zoom meeting was missing and a coach is assigned, generate it
                if (!$zoomRecreated && empty($existingSchedule->zoom_join_url) && (!empty($assignedCoachId) || !empty($existingSchedule->user_id))) {
                    try {
                        $coachEmail = null;
                        if (!empty($assignedCoachId)) {
                            $coachEmail = DB::table('users')->where('id', $assignedCoachId)->value('email');
                        } elseif (!empty($existingSchedule->user_id)) {
                            $coachEmail = DB::table('users')->where('id', $existingSchedule->user_id)->value('email');
                        }

                        $meetingData = $this->zoomService->createMeeting([
                            'host_email' => $coachEmail,
                            'topic' => $existingSchedule->class_name,
                            'start_time' => $classDateTime->format('Y-m-d\TH:i:s'),
                            'duration' => 60,
                            'agenda' => "Class: " . $existingSchedule->class_name . " for batch " . $batch->batch_name,
                        ]);
                        $updateData['zoom_meeting_id'] = $meetingData['id'];
                        $updateData['zoom_join_url']   = $meetingData['join_url'];
                        $updateData['zoom_start_url']  = $meetingData['start_url'];
                        $needsUpdate = true;
                    } catch (\Throwable $e) {
                        Log::warning("Zoom meeting generation failed for existing class {$existingSchedule->id}: " . $e->getMessage());
                    }
                }

                if ($needsUpdate && !empty($updateData)) {
                    $existingSchedule->update($updateData);
                    $updatedCount++;
                }

                continue;
            }

            // 5. Generate new Class & Schedule
            $serial = CoachClass::where('batch_id', $batch->id)->count() + 1;
            $className = "{$batch->batch_name} - Class {$serial}";

            $class = CoachClass::create([
                'user_id'    => $assignedCoachId,
                'batch_id'   => $batch->id,
                'class_name' => $className,
                'class_date' => $candidateDate->format('Y-m-d'),
                'class_time' => $sched->start_time,
            ]);

            $schedulePayload = [
                'class_id'      => $class->id,
                'batch_id'      => $batch->id,
                'batch_name'    => $batch->batch_name,
                'class_name'    => $className,
                'schedule_date' => $candidateDate->format('Y-m-d'),
                'schedule_time' => $sched->start_time,
                'user_id'       => $assignedCoachId,
            ];

            // Only create Zoom meeting if a coach is assigned (avoids creating orphan meetings under default VCA Coach)
            if ($assignedCoachId) {
                try {
                    $coachEmail = DB::table('users')->where('id', $assignedCoachId)->value('email');

                    $meetingData = $this->zoomService->createMeeting([
                        'host_email' => $coachEmail,
                        'topic'      => $className,
                        'start_time' => $classDateTime->format('Y-m-d\TH:i:s'),
                        'duration'   => 60,
                        'agenda'     => "Class: " . $className . " for batch " . $batch->batch_name,
                    ]);

                    $schedulePayload['zoom_meeting_id'] = $meetingData['id'];
                    $schedulePayload['zoom_join_url']   = $meetingData['join_url'];
                    $schedulePayload['zoom_start_url']  = $meetingData['start_url'];
                } catch (\Throwable $e) {
                    Log::warning("Zoom meeting creation failed for new class {$className}: " . $e->getMessage());
                }
            }

            Schedule::create($schedulePayload);
            $generatedCount++;
        }

        return [
            'batch_id' => $batch->id,
            'generated' => $generatedCount,
            'updated' => $updatedCount,
            'removed_orphans' => $removedOrphans,
        ];
    }

    /**
     * Delete any existing Zoom meeting on a schedule and create a fresh one under the given coach's email.
     */
    public function recreateZoomMeetingForCoach(Schedule $schedule, int $coachUserId, ?string $scheduleTime = null): array
    {
        if (!empty($schedule->zoom_meeting_id)) {
            try {
                $this->zoomService->deleteMeeting($schedule->zoom_meeting_id);
            } catch (\Throwable $e) {
                Log::warning("Failed to delete old Zoom meeting {$schedule->zoom_meeting_id} on coach change for schedule #{$schedule->id}: " . $e->getMessage());
            }
        }

        try {
            $coachEmail = DB::table('users')->where('id', $coachUserId)->value('email');
            $className = $schedule->class_name ?: ($schedule->batch_name . ' - Class');
            $dateStr = Carbon::parse($schedule->schedule_date)->format('Y-m-d');
            $timeStr = $scheduleTime ?? $schedule->schedule_time;
            $startTime = Carbon::parse($dateStr . ' ' . $timeStr)->format('Y-m-d\TH:i:s');

            $meeting = $this->zoomService->createMeeting([
                'host_email' => $coachEmail,
                'topic'      => $className,
                'start_time' => $startTime,
                'duration'   => 60,
                'agenda'     => "Class: {$className} for batch " . ($schedule->batch_name ?? 'Chess'),
            ]);

            return [
                'zoom_meeting_id' => $meeting['id'] ?? null,
                'zoom_join_url'   => $meeting['join_url'] ?? null,
                'zoom_start_url'  => $meeting['start_url'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::warning("Zoom meeting recreation failed on coach change for schedule #{$schedule->id}: " . $e->getMessage());
            return [
                'zoom_meeting_id' => null,
                'zoom_join_url'   => null,
                'zoom_start_url'  => null,
            ];
        }
    }

    /**
     * Synchronize schedules for all batches associated with a coach.
     *
     * @param int|Coach $coach
     * @return array
     */
    public function syncCoach($coach): array
    {
        if (is_numeric($coach)) {
            $coach = Coach::with('batches')->find($coach);
        } elseif ($coach instanceof Coach) {
            $coach->loadMissing('batches');
        }

        if (!$coach) {
            return ['status' => 'error', 'message' => 'Coach not found'];
        }

        $results = [];
        foreach ($coach->batches as $batch) {
            $results[$batch->id] = $this->syncBatch($batch);
        }

        return $results;
    }

    /**
     * Synchronize schedules across all batches in the academy.
     *
     * @return array
     */
    public function syncAll(): array
    {
        $batches = Batch::with('schedules')->get();
        $results = [];

        foreach ($batches as $batch) {
            $results[$batch->id] = $this->syncBatch($batch);
        }

        return $results;
    }
}

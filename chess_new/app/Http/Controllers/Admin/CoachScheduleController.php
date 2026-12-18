<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Batch;
use App\Models\Schedule;
use App\Models\CoachAvailability;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CoachScheduleController extends Controller
{
    /**
     * Coach Schedule Calendar
     */
    public function index(Request $request)
    {

        $selectedDate = $request->query('date');

        if (!$selectedDate) {
            $selectedDate = now()->toDateString();
        } else {
            try {
                $selectedDate = Carbon::createFromFormat(
                    'Y-m-d',
                    $selectedDate
                )->format('Y-m-d');
            } catch (\Exception $e) {
                $selectedDate = now()->toDateString();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Coaches
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | coaches table has `full_name`, NOT `name`.
        |
        */

        $coaches = Coach::query()
            ->orderBy('full_name', 'asc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Batches
        |--------------------------------------------------------------------------
        |
        | batches table has `batch_name`, NOT `name`.
        |
        */

        $batches = Batch::query()
            ->orderBy('batch_name', 'asc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Initial events
        |--------------------------------------------------------------------------
        |
        | We load events for the selected date so the page can render
        | immediately without depending only on JavaScript.
        |
        */

        $events = $this->getEventsForDate($selectedDate);

        /*
        |--------------------------------------------------------------------------
        | Summary
        |--------------------------------------------------------------------------
        */

        $summary = $this->buildSummary(
            $coaches,
            $events
        );

        return view('admin.coach-schedule', compact(
            'coaches',
            'batches',
            'selectedDate',
            'events',
            'summary'
        ));
    }


    /**
     * Calendar events API
     */
    public function events(Request $request)
    {
        $date = $request->query('date');

        if (!$date) {
            $date = now()->toDateString();
        }

        try {
            $date = Carbon::createFromFormat(
                'Y-m-d',
                $date
            )->format('Y-m-d');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid date format. Expected Y-m-d.',
                'events' => [],
            ], 422);
        }

        $events = $this->getEventsForDate($date);

        return response()->json([
            'success' => true,
            'date' => $date,
            'events' => $events,
        ]);
    }


    /**
     * Build all calendar events for one date.
     *
     * Sources:
     *
     * 1. schedules
     * 2. coach_availabilities
     */
    private function getEventsForDate(string $date): array
    {
        $events = [];

        /*
        |--------------------------------------------------------------------------
        | 1. ACTUAL SCHEDULES
        |--------------------------------------------------------------------------
        |
        | These are real class/schedule records.
        |
        */

        $schedules = Schedule::query()
            ->with([
                'coach',
                'batch',
                'class',
                'standbyCoach',
            ])
            ->whereDate('schedule_date', $date)
            ->orderBy('schedule_time', 'asc')
            ->get();

        foreach ($schedules as $schedule) {

            /*
            |--------------------------------------------------------------------------
            | Coach
            |--------------------------------------------------------------------------
            */

            $coach = $schedule->coach;

            if (!$coach) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Coach Name
            |--------------------------------------------------------------------------
            */

            $coachName = $coach->full_name ?? 'Unknown Coach';

            /*
            |--------------------------------------------------------------------------
            | Batch Name
            |--------------------------------------------------------------------------
            */

            $batchName = null;

            if ($schedule->batch) {
                $batchName = $schedule->batch->batch_name;
            }

            /*
            | schedules table also contains batch_name.
            | Use it as fallback.
            */

            if (!$batchName && !empty($schedule->batch_name)) {
                $batchName = $schedule->batch_name;
            }

            $batchName = $batchName ?: 'Batch';


            /*
            |--------------------------------------------------------------------------
            | Class Name
            |--------------------------------------------------------------------------
            */

            $className = null;

            if ($schedule->class) {
                $className = $schedule->class->class_name ?? null;
            }

            /*
            | schedules table also contains class_name.
            | Use it as fallback.
            */

            if (!$className && !empty($schedule->class_name)) {
                $className = $schedule->class_name;
            }

            $className = $className ?: 'Class';


            /*
            |--------------------------------------------------------------------------
            | Status Mapping
            |--------------------------------------------------------------------------
            */

            $status = $schedule->status;

            switch ($status) {

                case 'completed':
                    $eventStatus = 'completed';
                    $statusLabel = 'Completed';
                    $eventColor = 'completed';
                    break;

                case 'cancelled_by_coach':
                    $eventStatus = 'cancelled';
                    $statusLabel = 'Cancelled by Coach';
                    $eventColor = 'cancelled';
                    break;

                case 'cancelled_by_student':
                    $eventStatus = 'cancelled';
                    $statusLabel = 'Cancelled by Student';
                    $eventColor = 'cancelled';
                    break;

                case 'pending':
                default:
                    $eventStatus = 'scheduled';
                    $statusLabel = 'Scheduled';
                    $eventColor = 'scheduled';
                    break;
            }


            /*
            |--------------------------------------------------------------------------
            | Schedule Time
            |--------------------------------------------------------------------------
            */

            $scheduleTime = $schedule->schedule_time;

            if (!$scheduleTime) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Standby Coach
            |--------------------------------------------------------------------------
            */

            $standbyCoach = null;

            if ($schedule->standbyCoach) {
                $standbyCoach = [
                    'id' => $schedule->standbyCoach->id,
                    'name' => $schedule->standbyCoach->full_name,
                ];
            }


            /*
            |--------------------------------------------------------------------------
            | Schedule Event
            |--------------------------------------------------------------------------
            */

            $events[] = [
                'id' => 'schedule-' . $schedule->id,

                'type' => 'schedule',

                'coach_id' => $coach->id,
                'coach_user_id' => $coach->user_id,

                'coach_name' => $coachName,

                'batch_id' => $schedule->batch_id,
                'batch_name' => $batchName,

                'class_id' => $schedule->class_id,
                'class_name' => $className,

                'date' => $date,

                'start_time' => $this->formatTime($scheduleTime),

                /*
                | Schedule table currently has only schedule_time.
                | Do NOT invent an end_time.
                |
                | UI can use its configured slot duration.
                */

                'end_time' => null,

                'status' => $eventStatus,
                'status_label' => $statusLabel,
                'color_type' => $eventColor,

                'is_started' => (bool) $schedule->is_started,
                'started_at' => $schedule->started_at,

                'zoom' => [
                    'join_url' => $schedule->zoom_join_url,
                    'meeting_id' => $schedule->zoom_meeting_id,
                    'start_url' => $schedule->zoom_start_url,
                    'recording_url' => $schedule->zoom_recording_url,
                    'recording_password' => $schedule->zoom_recording_password,
                    'recording_uploaded_at' => $schedule->zoom_recording_uploaded_at,
                ],

                'standby_coach' => $standbyCoach,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | 2. COACH UNAVAILABILITY
        |--------------------------------------------------------------------------
        |
        | Actual unavailable periods come from coach_availabilities.
        |
        */

        $availabilities = CoachAvailability::query()
            ->with('coach')
            ->whereDate('date', $date)
            ->orderBy('start_time', 'asc')
            ->get();

        foreach ($availabilities as $availability) {

            $coach = $availability->coach;

            if (!$coach) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Check whether this unavailable period overlaps
            | with a scheduled class.
            |--------------------------------------------------------------------------
            */

            $hasConflict = $this->hasScheduleConflict(
                $availability,
                $events
            );


            /*
            |--------------------------------------------------------------------------
            | Conflict or normal unavailable
            |--------------------------------------------------------------------------
            */

            if ($hasConflict) {

                $status = 'conflict';
                $statusLabel = 'Conflict';
                $colorType = 'conflict';

            } else {

                $status = 'unavailable';
                $statusLabel = 'Unavailable';
                $colorType = 'unavailable';
            }


            $events[] = [
                'id' => 'availability-' . $availability->id,

                'type' => 'availability',

                'coach_id' => $coach->id,
                'coach_user_id' => $coach->user_id,

                'coach_name' => $coach->full_name,

                'batch_id' => null,
                'batch_name' => null,

                'class_id' => null,
                'class_name' => null,

                'date' => $date,

                'start_time' => $this->formatTime(
                    $availability->start_time
                ),

                'end_time' => $this->formatTime(
                    $availability->end_time
                ),

                'status' => $status,
                'status_label' => $statusLabel,
                'color_type' => $colorType,

                'reason' => $availability->reason,

                'is_started' => false,
                'started_at' => null,

                'zoom' => null,

                'standby_coach' => null,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Sort events
        |--------------------------------------------------------------------------
        */

        usort($events, function ($a, $b) {

            $coachCompare = strcmp(
                $a['coach_name'],
                $b['coach_name']
            );

            if ($coachCompare !== 0) {
                return $coachCompare;
            }

            return strcmp(
                $a['start_time'] ?? '',
                $b['start_time'] ?? ''
            );
        });


        return $events;
    }


    /**
     * Check whether an availability period overlaps
     * an actual schedule.
     *
     * NOTE:
     * schedules currently contain only schedule_time,
     * so we compare against the availability window.
     */
    private function hasScheduleConflict(
        CoachAvailability $availability,
        array $events
    ): bool {

        $availabilityCoachId = $availability->coach_id;

        $availabilityStart = Carbon::parse(
            $availability->start_time
        );

        $availabilityEnd = Carbon::parse(
            $availability->end_time
        );

        foreach ($events as $event) {

            if ($event['type'] !== 'schedule') {
                continue;
            }

            if ($event['coach_id'] != $availabilityCoachId) {
                continue;
            }

            if (empty($event['start_time'])) {
                continue;
            }

            $scheduleTime = Carbon::parse(
                $event['start_time']
            );

            /*
            | A schedule is considered conflicting if its start time
            | falls inside the unavailable period.
            */

            if (
                $scheduleTime->greaterThanOrEqualTo($availabilityStart)
                &&
                $scheduleTime->lessThanOrEqualTo($availabilityEnd)
            ) {
                return true;
            }
        }

        return false;
    }


    /**
     * Summary cards.
     */
    private function buildSummary(
        $coaches,
        array $events
    ): array {

        $totalCoaches = $coaches->count();

        $scheduledCoachIds = [];

        $unavailableCoachIds = [];

        foreach ($events as $event) {

            if (
                $event['type'] === 'schedule'
                &&
                $event['status'] === 'scheduled'
            ) {
                $scheduledCoachIds[] = $event['coach_id'];
            }

            if (
                $event['type'] === 'availability'
                &&
                in_array(
                    $event['status'],
                    ['unavailable', 'conflict']
                )
            ) {
                $unavailableCoachIds[] = $event['coach_id'];
            }
        }

        $scheduledCoachIds = array_unique(
            $scheduledCoachIds
        );

        $unavailableCoachIds = array_unique(
            $unavailableCoachIds
        );

        /*
        | A coach is busy if scheduled.
        | Unavailable takes priority for summary.
        */

        $busyCoachIds = array_diff(
            $scheduledCoachIds,
            $unavailableCoachIds
        );

        $busyCount = count($busyCoachIds);

        $unavailableCount = count(
            $unavailableCoachIds
        );

        $availableCount = max(
            0,
            $totalCoaches
                - $busyCount
                - $unavailableCount
        );

        return [
            'total' => $totalCoaches,
            'available' => $availableCount,
            'busy' => $busyCount,
            'unavailable' => $unavailableCount,
        ];
    }


    /**
     * Format database time safely.
     */
    private function formatTime($time): ?string
    {
        if (!$time) {
            return null;
        }

        try {
            return Carbon::parse($time)->format('H:i');
        } catch (\Exception $e) {
            return null;
        }
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $isAdmin = in_array($user->user_type, ['admin', 'staff']);
        $isCoach = $user->user_type == 'coach';
        $isStudent = $user->user_type == 'student';
        
        $batches = collect();
        $allStudents = collect();
        $viewType = 'table';
        $calendarData = [];
        $tableData = null;
        
        // ---------------------------------------------------------
        // STUDENT ROLE
        // ---------------------------------------------------------
        if ($isStudent) {
            $student = Student::with(['batch', 'attendances.schedule'])
                ->where('user_id', $user->id)
                ->first();
                
            $month = $request->input('month');
            $activeMonth = $month ?: date('Y-m');
            
            $calendarData = '[]';
            if ($student) {
                $calendarData = $this->getCalendarData($student->id, $activeMonth);
            }
            $viewType = 'calendar';
            
            return view('attendance.index', compact('viewType', 'calendarData', 'student', 'isStudent', 'isAdmin', 'isCoach', 'tableData', 'activeMonth', 'month', 'batches', 'allStudents'));
        }

        // ---------------------------------------------------------
        // ADMIN & COACH ROLES
        // ---------------------------------------------------------
        $coachBatches = [];
        
        if ($isAdmin) {
            $batches = Batch::orderBy('batch_name')->get();
            $allStudents = Student::orderBy('name')->get();
        } elseif ($isCoach) {
            $coachBatches = DB::table('coach_batches')
                ->join('coaches', 'coach_batches.coach_id', '=', 'coaches.id')
                ->where('coaches.user_id', $user->id)
                ->pluck('coach_batches.batch_id')
                ->toArray();
                
            $batches = Batch::whereIn('id', $coachBatches)->orderBy('batch_name')->get();
            $allStudents = Student::whereIn('batch_id', $coachBatches)->orderBy('name')->get();
        }

        // Fetch unread attendance alerts (consecutive absent alerts)
        $attendanceAlertsQuery = DB::table('attendance_alerts')
            ->join('students', 'attendance_alerts.student_id', '=', 'students.id')
            ->join('batches', 'attendance_alerts.batch_id', '=', 'batches.id')
            ->select(
                'attendance_alerts.*',
                'students.name as student_name',
                'students.phone_no as student_phone',
                'students.email as student_email',
                'students.address as student_address',
                'students.stu_coordinator_name',
                'students.stu_coordinator_number',
                'batches.batch_name'
            )
            ->where('attendance_alerts.is_read', false);

        if ($isCoach) {
            $attendanceAlertsQuery->whereIn('attendance_alerts.batch_id', $coachBatches);
        }

        $attendanceAlerts = $attendanceAlertsQuery->orderBy('attendance_alerts.updated_at', 'desc')->get();

        $month = $request->input('month');
        $activeMonth = $month ?: date('Y-m');
        $viewType = $request->input('view', 'table');

        // Check if calendar view is explicitly requested for a specific student
        $selectedStudent = null;
        $calendarData = '[]';

        if ($request->filled('student_id')) {
            $selectedStudent = Student::with(['batch', 'attendances.schedule'])->find($request->student_id);
        } elseif ($request->filled('student_name')) {
            $studentMatch = Student::where('name', 'like', '%' . trim($request->student_name) . '%');
            if ($isCoach) {
                $studentMatch->whereIn('batch_id', $coachBatches);
            }
            if ($request->filled('batch_id')) {
                $studentMatch->where('batch_id', $request->batch_id);
            }
            if ($studentMatch->count() === 1) {
                $selectedStudent = $studentMatch->first();
            }
        }

        if ($selectedStudent) {
            if ($isCoach && !in_array($selectedStudent->batch_id, $coachBatches)) {
                abort(403, 'Unauthorized Access');
            }
            $calendarData = $this->getCalendarData($selectedStudent->id, $month);
        }

        if ($viewType == 'calendar' && $selectedStudent) {
            return view('attendance.index', compact('viewType', 'calendarData', 'batches', 'allStudents', 'selectedStudent', 'isAdmin', 'isCoach', 'isStudent', 'month', 'activeMonth', 'tableData', 'attendanceAlerts'));
        }

        // Table View
        $viewType = 'table';
        
        // Filter attendances by month if specified
        $attendancesRelation = function ($query) use ($month) {
            $query->whereHas('schedule', function ($sq) use ($month) {
                $sq->where('status', 'completed');
                if ($month) {
                    $year = date('Y', strtotime($month));
                    $monthNum = date('m', strtotime($month));
                    $sq->whereYear('schedule_date', $year)
                       ->whereMonth('schedule_date', $monthNum);
                }
            })->with('schedule');
        };

        $query = Student::with(['batch', 'attendances' => $attendancesRelation]);
        
        // Filter by Student ID
        if ($request->filled('student_id')) {
            $query->where('id', $request->student_id);
        }

        // Filter by Student Name (Text search)
        if ($request->filled('student_name')) {
            $query->where('name', 'like', '%' . trim($request->student_name) . '%');
        }

        // Filter by Batch
        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
            if ($isCoach && !in_array($request->batch_id, $coachBatches)) {
                abort(403, 'Unauthorized Access');
            }
        } elseif ($isCoach) {
            $query->whereIn('batch_id', $coachBatches);
        }
        
        $tableData = $query->orderBy('name')->paginate(20)->withQueryString();
            
        return view('attendance.index', compact('viewType', 'tableData', 'batches', 'allStudents', 'selectedStudent', 'calendarData', 'isAdmin', 'isCoach', 'isStudent', 'month', 'activeMonth', 'attendanceAlerts'));
    }

    private function getCalendarData($studentId, $month = null)
    {
        $query = Attendance::with('schedule')
            ->where('student_id', $studentId)
            ->whereHas('schedule', function($q) use ($month){
                $q->where('status', 'completed');
                if ($month) {
                    $year = date('Y', strtotime($month));
                    $monthNum = date('m', strtotime($month));
                    $q->whereYear('schedule_date', $year)
                      ->whereMonth('schedule_date', $monthNum);
                }
            });
            
        $attendances = $query->get();
            
        $events = [];
        foreach ($attendances as $att) {
            if ($att->schedule && $att->schedule->schedule_date) {
                $events[] = [
                    'title'                => $att->is_present ? 'Present' : 'Absent',
                    'start'                => $att->schedule->schedule_date,
                    'color'                => $att->is_present ? '#28a745' : '#dc3545', // Green for Present, Red for Absent
                    'allDay'               => true,
                    'statusText'           => $att->is_present ? 'Present' : 'Absent',
                    'durationMinutes'      => (int) ($att->duration_minutes ?? 0),
                    'attendancePercentage' => (float) ($att->attendance_percentage ?? 0.0),
                    'joinTime'             => $att->join_time ? Carbon::parse($att->join_time)->format('h:i A') : null,
                    'leaveTime'            => $att->leave_time ? Carbon::parse($att->leave_time)->format('h:i A') : null,
                    'batchName'            => $att->schedule->batch_name ?? 'N/A',
                    'classTopic'           => $att->schedule->class_name ?? 'N/A',
                    'classTime'            => \Carbon\Carbon::parse($att->schedule->schedule_time)->format('g:i A')
                ];
            }
        }
        
        return json_encode($events);
    }

    /**
     * AJAX endpoint for the Attendance Side Drawer calendar data.
     */
    public function studentCalendarData(Request $request)
    {
        $user = auth()->user();
        $isAdmin = in_array($user->user_type, ['admin', 'staff']);
        $isCoach = $user->user_type == 'coach';
        $isStudent = $user->user_type == 'student';

        $studentId = $request->input('student_id');

        if ($isStudent) {
            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student record not found.'], 404);
            }
        } else {
            if (!$studentId) {
                return response()->json(['success' => false, 'message' => 'Student ID is required.'], 400);
            }
            $student = Student::with('batch')->find($studentId);
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found.'], 404);
            }

            if ($isCoach) {
                $coachBatches = DB::table('coach_batches')
                    ->join('coaches', 'coach_batches.coach_id', '=', 'coaches.id')
                    ->where('coaches.user_id', $user->id)
                    ->pluck('coach_batches.batch_id')
                    ->toArray();

                if (!in_array($student->batch_id, $coachBatches)) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
                }
            }
        }

        $monthStr = $request->input('month');
        if (!$monthStr || !preg_match('/^\d{4}-\d{2}$/', $monthStr)) {
            $monthStr = date('Y-m');
        }

        $carbonMonth = Carbon::parse($monthStr . '-01');
        $year = (int)$carbonMonth->format('Y');
        $monthNum = (int)$carbonMonth->format('m');
        $daysInMonth = $carbonMonth->daysInMonth;
        $startDayOfWeek = $carbonMonth->copy()->startOfMonth()->dayOfWeek; // 0 (Sun) - 6 (Sat)
        $monthLabel = $carbonMonth->format('F Y');
        $prevMonth = $carbonMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $carbonMonth->copy()->addMonth()->format('Y-m');
        $todayStr = Carbon::today()->format('Y-m-d');

        // Query all completed schedule attendances for this student in this month
        $attendances = Attendance::with('schedule')
            ->where('student_id', $student->id)
            ->whereHas('schedule', function ($q) use ($year, $monthNum) {
                $q->where('status', 'completed')
                  ->whereYear('schedule_date', $year)
                  ->whereMonth('schedule_date', $monthNum);
            })
            ->get();

        $eventsByDate = [];
        $classList = [];
        $monthPresent = 0;
        $monthAbsent = 0;

        foreach ($attendances as $att) {
            $sch = $att->schedule;
            if (!$sch || !$sch->schedule_date) continue;

            $date = Carbon::parse($sch->schedule_date)->format('Y-m-d');
            $isPresent = (bool)$att->is_present;
            if ($isPresent) {
                $monthPresent++;
            } else {
                $monthAbsent++;
            }

            $durationMinutes = (int) ($att->duration_minutes ?? 0);
            $attPercentage = (float) ($att->attendance_percentage ?? 0.0);
            $matchedBy = $att->matched_by ?? null;

            $eventItem = [
                'status'                => $isPresent ? 'Present' : 'Absent',
                'is_present'            => $isPresent,
                'duration_minutes'      => $durationMinutes,
                'attendance_percentage' => $attPercentage,
                'join_time'             => $att->join_time ? Carbon::parse($att->join_time)->format('h:i A') : null,
                'leave_time'            => $att->leave_time ? Carbon::parse($att->leave_time)->format('h:i A') : null,
                'matched_by'            => $matchedBy,
                'class_name'            => $sch->class_name ?? 'Chess Class',
                'batch_name'            => $sch->batch_name ?? ($student->batch->batch_name ?? 'Batch'),
                'time'                  => $sch->schedule_time ? Carbon::parse($sch->schedule_time)->format('h:i A') : '—',
                'date'                  => Carbon::parse($sch->schedule_date)->format('d M Y'),
                'date_raw'              => $date,
            ];

            $eventsByDate[$date][] = $eventItem;
            $classList[] = $eventItem;
        }

        // Sort class list by date ascending
        usort($classList, function ($a, $b) {
            return strcmp($a['date_raw'], $b['date_raw']);
        });

        $totalClasses = $monthPresent + $monthAbsent;
        $percentage = $totalClasses > 0 ? round(($monthPresent / $totalClasses) * 100, 1) : 0;

        // Build 1 to $daysInMonth array
        $days = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%04d-%02d-%02d', $year, $monthNum, $d);
            $hasEvents = isset($eventsByDate[$dateStr]);
            $dayEvents = $hasEvents ? $eventsByDate[$dateStr] : [];

            $hasAbsent = false;
            $hasPresent = false;
            foreach ($dayEvents as $ev) {
                if ($ev['is_present']) $hasPresent = true;
                else $hasAbsent = true;
            }

            $days[] = [
                'day'         => $d,
                'date'        => $dateStr,
                'is_today'    => ($dateStr === $todayStr),
                'has_events'  => $hasEvents,
                'has_present' => $hasPresent,
                'has_absent'  => $hasAbsent,
                'events'      => $dayEvents,
            ];
        }

        return response()->json([
            'success'     => true,
            'student'     => [
                'id'         => $student->id,
                'name'       => $student->name,
                'batch_name' => $student->batch->batch_name ?? '—',
                'avatar'     => strtoupper(substr($student->name, 0, 1)),
            ],
            'month'       => $monthStr,
            'monthLabel'  => $monthLabel,
            'prevMonth'   => $prevMonth,
            'nextMonth'   => $nextMonth,
            'stats'       => [
                'total'      => $totalClasses,
                'present'    => $monthPresent,
                'absent'     => $monthAbsent,
                'percentage' => $percentage,
            ],
            'calendar'    => [
                'daysInMonth'    => $daysInMonth,
                'startDayOfWeek' => $startDayOfWeek,
                'days'           => $days,
            ],
            'classList'   => $classList,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Coordinator;
use App\Models\DashboardSetting;
use App\Models\Student;
use App\Models\Coach;
use App\Models\Enquiry;
use App\Models\Batch;
use App\Models\StaffDetail;
use App\Models\Schedule;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function adminDashboard()
    {
        $user = Auth::user();
        $isCoach = ($user->user_type == 'coach' || $user->user_type == 'Coach');
        $currentCoach = null;
        if ($isCoach) {
            $currentCoach = Coach::where('user_id', $user->id)->first();
        }

        // Redirect student to student profile
        if ($user->user_type == 'student' || $user->user_type == 'Student') {
            return redirect('/admin/student/profile');
        }

        // If logged-in user is staff
        if ($user->user_type == 'staff') {
            $staff = StaffDetail::where('user_id', $user->id)->first();
            return view('admin.dashboard', compact('staff'));
        }

        // Admin dashboard - actual active counts
        $studentCount = Student::where('status', 'active')->count();
        $coachCount   = Coach::where('is_active', 1)->count();
        $contactCount = Enquiry::count();
        $batchCount   = Batch::count();

        $studentCoordinator = Coordinator::where('type', 'student')->first();
        $coachCoordinator   = Coordinator::where('type', 'coach')->first();

        // Today's classes
        $todayClassesQuery = Schedule::with(['coach', 'batch'])
            ->whereDate('schedule_date', \Carbon\Carbon::today())
            ->orderBy('schedule_time');

        if ($isCoach && $currentCoach) {
            $todayClassesQuery->where('user_id', $user->id);
        }
        $todayClasses = $todayClassesQuery->get();

        if ($isCoach && $currentCoach) {
            $activeCoaches = collect([$currentCoach]);
        } else {
            $activeCoaches = \App\Models\Coach::where('status', 'Approved')->with('user')->orderBy('full_name')->get();
        }

        // Map available coaches for any unassigned classes today
        $availableCoachesMap = [];
        foreach ($todayClasses as $class) {
            if (is_null($class->user_id)) {
                $availableCoachesMap[$class->id] = Coach::getAvailableCoachesForSlot($class->schedule_date, $class->schedule_time);
            }
        }

        // Fetch Coach Leaves for the Calendar
        $leavesQuery = \App\Models\CoachAvailability::with('coach')
            ->whereMonth('date', \Carbon\Carbon::now()->month)
            ->whereYear('date', \Carbon\Carbon::now()->year);

        if ($isCoach && $currentCoach) {
            $leavesQuery->where('coach_id', $currentCoach->id);
        }
        $currentMonthLeaves = $leavesQuery->get();

        // Organize leaves by date
        $calendarLeaves = [];
        $allLeavesData = [];
        foreach ($currentMonthLeaves as $leave) {
            $date = $leave->date;
            if (!isset($calendarLeaves[$date])) {
                $calendarLeaves[$date] = [];
                $allLeavesData[$date] = [];
            }
            if ($leave->coach) {
                $timeStr = \Carbon\Carbon::parse($leave->start_time)->format('h:i A') . ' - ' . \Carbon\Carbon::parse($leave->end_time)->format('h:i A');
                $calendarLeaves[$date][] = $leave->coach->full_name . ' (' . $timeStr . ')';
                $allLeavesData[$date][] = [
                    'coach_id'   => $leave->coach_id,
                    'coach_name' => $leave->coach->full_name,
                    'time'       => $timeStr,
                    'reason'     => $leave->reason ?? '',
                ];
            }
        }

        $batches = Batch::orderBy('batch_name')->get();

        // Fetch unread attendance alerts (2+ days absent)
        $attendanceAlerts = \DB::table('attendance_alerts')
            ->join('students', 'attendance_alerts.student_id', '=', 'students.id')
            ->join('batches', 'attendance_alerts.batch_id', '=', 'batches.id')
            ->select(
                'attendance_alerts.*',
                'students.name as student_name',
                'students.phone_no as student_phone',
                'batches.batch_name'
            )
            ->where('attendance_alerts.is_read', false)
            ->orderBy('attendance_alerts.updated_at', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'studentCount',
            'coachCount',
            'contactCount',
            'batchCount',
            'studentCoordinator',
            'coachCoordinator',
            'todayClasses',
            'availableCoachesMap',
            'calendarLeaves',
            'allLeavesData',
            'activeCoaches',
            'batches',
            'attendanceAlerts',
            'isCoach',
            'currentCoach'
        ));
    }

    /**
     * Update Coordinator
     */
    public function updateCoordinator(Request $request)
    {
        $request->validate([
            'type' => 'required|in:student,coach',
            'coordinator_name' => 'required|string|max:255',
            'coordinator_phone' => 'required|string|max:20',
            'batch_id' => 'nullable|integer'
        ]);

        if ($request->type == 'student' && $request->filled('batch_id')) {
            // Batch-wise update
            \App\Models\Student::where('batch_id', $request->batch_id)->update([
                'stu_coordinator_name'   => $request->coordinator_name,
                'stu_coordinator_number' => $request->coordinator_phone,
            ]);
            
            $successMessage = 'Batch Coordinator updated successfully for all students in the selected batch!';
        } else {
            $successMessage = 'Global Coordinator updated successfully!';
        }

        // Global Update - Update Coordinators Table
        Coordinator::updateOrCreate(
            [
                'type' => $request->type
            ],
            [
                'coordinator_name'  => $request->coordinator_name,
                'coordinator_phone' => $request->coordinator_phone,
            ]
        );

        // Dashboard Settings
        $settings = DashboardSetting::first();

        if (!$settings) {
            $settings = new DashboardSetting();
        }

        // Coach
        if ($request->type == 'coach') {
            $settings->coach_coordinator_name = $request->coordinator_name;
            $settings->coach_coordinator_phone = $request->coordinator_phone;
        }

        // Student
        if ($request->type == 'student') {
            $settings->student_coordinator_name = $request->coordinator_name;
            $settings->student_coordinator_phone = $request->coordinator_phone;
            
            // Global update: update ALL students with the new coordinator details
            // so they reflect immediately in the student list as well
            \App\Models\Student::query()->update([
                'stu_coordinator_name'   => $request->coordinator_name,
                'stu_coordinator_number' => $request->coordinator_phone,
            ]);
        }

        $settings->save();

        return redirect()
            ->back()
            ->with('success', $successMessage);
    }

    public function resolveAttendanceAlert($id)
    {
        \DB::table('attendance_alerts')->where('id', $id)->update([
            'is_read' => 1,
            'updated_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Alert resolved successfully!');
    }
}
<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Business;
use App\Models\Employee;
use App\Models\Location;
use App\Models\Department;
use App\Models\AttendanceDaily;
use App\Models\AttendanceDailyDetail;
use Carbon\Carbon;

class AttendanceDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $business_id = $user->active_business_id;

        if (!$business_id) {
            return redirect()->route('business.dashboard');
        }

        // Filters
        $dateFilter = $request->input('date', date('Y-m-d'));
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $topX = $request->input('top_x', 10);

        // Fetch filter options
        $locations = Location::where('business_id', $business_id)->get();
        $departments = Department::where('business_id', $business_id)->get();

        // Base query for employees based on filters
        $employeeQuery = Employee::where('business_id', $business_id)->where('status', 'active');
        
        if ($locationId || $departmentId) {
            $employeeQuery->whereHas('workProfiles', function($q) use ($locationId, $departmentId) {
                if ($locationId) {
                    $q->where('location_id', $locationId);
                }
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                }
            });
        }
        
        $employeeIds = $employeeQuery->pluck('user_id')->toArray();
        $employeeRecordIds = $employeeQuery->pluck('id')->toArray();
        $totalEmployees = count($employeeIds);

        // Fetch Attendance for the selected date
        $attendances = AttendanceDaily::where('business_id', $business_id)
            ->whereIn('employee_id', $employeeIds)
            ->where('attendance_date', $dateFilter)
            ->get();

        // Load all punches for these records to check for pending (missing out punch)
        $attendanceIds = $attendances->pluck('id')->toArray();
        $allPunches = AttendanceDailyDetail::whereIn('attendance_daily_id', $attendanceIds)->get()->groupBy('attendance_daily_id');

        $onLeaveRecordIds = \App\Models\LeaveRequest::where('business_id', $business_id)
            ->whereIn('employee_id', $employeeRecordIds)
            ->where('status', 'Approved')
            ->where('from_date', '<=', $dateFilter)
            ->where('to_date', '>=', $dateFilter)
            ->pluck('employee_id')->toArray();
            
        $onLeaveUserIds = Employee::whereIn('id', $onLeaveRecordIds)->pluck('user_id')->toArray();

        // Evaluate categories dynamically per employee
        $isHoliday = \App\Models\Holiday::where('business_id', $business_id)->where('date', $dateFilter)->exists();
        $dayOfWeekString = strtolower(date('l', strtotime($dateFilter))) . '_weeks';
        
        // Calculate week of month
        $firstDayOfMonth = date('Y-m-01', strtotime($dateFilter));
        $dayOfWeekFirstDay = date('w', strtotime($firstDayOfMonth)); // 0 (Sun) to 6 (Sat)
        $dayOfMonth = date('j', strtotime($dateFilter));
        $weekOfMonthExact = ceil($dayOfMonth / 7);

        $presentUserIds = [];
        $halfDayUserIds = [];
        $leaveUserIds = $onLeaveUserIds;
        $weekOffUserIds = [];
        $holidayUserIds = [];
        $absentUserIds = [];
        $shiftNotStartedUserIds = [];
        $noShowUserIds = [];
        $pendingUserIds = [];

        $employeesWithPolicy = Employee::with('policy.weekOffPolicy', 'policy.shiftPolicy.defaultShift')->whereIn('user_id', $employeeIds)->get();
        $attendanceRecordsByEmployee = $attendances->keyBy('employee_id');

        foreach ($employeesWithPolicy as $emp) {
            // Check if they are on approved leave
            if (in_array($emp->user_id, $onLeaveUserIds)) {
                $emp->calculated_status = 'Leave';
                continue; 
            }

            // If there's an explicit daily attendance record
            $record = $attendanceRecordsByEmployee->get($emp->user_id);
            if ($record) {
                $status = strtolower($record->status);
                if (in_array($status, ['present', 'half_day', 'half day'])) {
                    // Check punches for Pending vs Present
                    $punches = $allPunches->get($record->id) ?? collect();
                    
                    if ($punches->count() > 0) {
                        $lastPunch = $punches->sortByDesc('id')->first();
                        // If they have punched IN but no OUT punch
                        if ($lastPunch && !$lastPunch->punch_out_time) {
                            $pendingUserIds[] = $emp->user_id;
                            $emp->calculated_status = 'Pending';
                        } else {
                            if (in_array($status, ['half_day', 'half day'])) {
                                $halfDayUserIds[] = $emp->user_id;
                                $emp->calculated_status = 'Half Day';
                            } else {
                                $presentUserIds[] = $emp->user_id;
                                $emp->calculated_status = 'Present';
                            }
                        }
                    } else {
                        // Marked present manually but no punches?
                        if (in_array($status, ['half_day', 'half day'])) {
                            $halfDayUserIds[] = $emp->user_id;
                            $emp->calculated_status = 'Half Day';
                        } else {
                            $presentUserIds[] = $emp->user_id;
                            $emp->calculated_status = 'Present';
                        }
                    }
                    continue;
                } elseif ($status === 'absent') {
                    $absentUserIds[] = $emp->user_id;
                    $emp->calculated_status = 'Absent';
                    continue;
                } elseif ($status === 'weekoff') {
                    $weekOffUserIds[] = $emp->user_id;
                    $emp->calculated_status = 'WeekOff';
                    continue;
                } elseif ($status === 'holiday') {
                    $holidayUserIds[] = $emp->user_id;
                    $emp->calculated_status = 'Holiday';
                    continue;
                }
            }

            // If no explicit record, deduce based on policy/time
            $isEmpWeekOff = false;
            $weekOffPolicy = $emp->policy->weekOffPolicy ?? null;
            if ($weekOffPolicy) {
                $weeks = $weekOffPolicy->$dayOfWeekString ?? [];
                if (is_array($weeks) && (in_array((string)$weekOfMonthExact, $weeks) || in_array($weekOfMonthExact, $weeks))) {
                    $isEmpWeekOff = true;
                }
            } else {
                // Fallback to default weekend (Sunday & Saturday)
                $w = date('w', strtotime($dateFilter));
                $isEmpWeekOff = ($w == 0 || $w == 6);
            }

            if ($isEmpWeekOff) {
                $weekOffUserIds[] = $emp->user_id;
                $emp->calculated_status = 'WeekOff';
            } elseif ($isHoliday) {
                $holidayUserIds[] = $emp->user_id;
                $emp->calculated_status = 'Holiday';
            } else {
                // Determine Absent, No Show, or Shift Not Started
                if ($dateFilter < date('Y-m-d')) {
                    $absentUserIds[] = $emp->user_id;
                    $emp->calculated_status = 'Absent';
                } elseif ($dateFilter > date('Y-m-d')) {
                    $shiftNotStartedUserIds[] = $emp->user_id;
                    $emp->calculated_status = 'Shift Not Started';
                } else {
                    $shift = $emp->policy->shiftPolicy->defaultShift ?? null;
                    if ($shift && $shift->start_time) {
                        if (date('H:i:s') < $shift->start_time) {
                            $shiftNotStartedUserIds[] = $emp->user_id;
                            $emp->calculated_status = 'Shift Not Started';
                        } else {
                            $noShowUserIds[] = $emp->user_id;
                            $emp->calculated_status = 'No Show';
                        }
                    } else {
                        // Without a shift, default to No Show for today
                        $noShowUserIds[] = $emp->user_id;
                        $emp->calculated_status = 'No Show';
                    }
                }
            }
        }

        $presentCount = count($presentUserIds) + count($halfDayUserIds);
        $leavesCount = count($leaveUserIds);
        $absentCount = count($absentUserIds);
        $weekOffCount = count($weekOffUserIds);
        $holidayCount = count($holidayUserIds);
        $shiftNotStartedCount = count($shiftNotStartedUserIds);
        $noShowCount = count($noShowUserIds);
        $pendingCount = count($pendingUserIds);

        $attendanceData = [$presentCount, $leavesCount, $absentCount, $weekOffCount, $holidayCount, $shiftNotStartedCount, $noShowCount, $pendingCount];

        // Late Comers vs On-time (Among those who punched in)
        $lateComers = $attendances->where('is_late', true)->count();
        $onTime = max(0, $presentCount - $lateComers);
        $lateComersData = [$onTime, $lateComers];

        // Fetch employee lists for the UI tabs
        $leavesList = Employee::with(['workProfiles.department', 'workProfiles.location', 'user'])
            ->whereIn('id', $onLeaveRecordIds)
            ->take($topX)
            ->get();

        $lateComersList = collect();
        $earlyGoersList = collect();
        $earlyGoersCount = 0;

        // Process all employees to find Late/Early/Punches
        // Actually, we already have employeesWithPolicy and allPunches. Let's use them directly.
        foreach ($employeesWithPolicy as $empRecord) {
            $record = $attendanceRecordsByEmployee->get($empRecord->user_id);
            if ($record) {
                $punches = $allPunches->get($record->id) ?? collect();
                
                $firstDetail = $punches->sortBy('punch_in_time')->first();
                $lastDetail = $punches->sortByDesc('punch_out_time')->first();
                
                $empRecord->time_in = $firstDetail && $firstDetail->punch_in_time ? \Carbon\Carbon::parse($firstDetail->punch_in_time)->format('H:i') : '-';
                $empRecord->time_out = $lastDetail && $lastDetail->punch_out_time ? \Carbon\Carbon::parse($lastDetail->punch_out_time)->format('H:i') : '-';

                if ($record->is_late) {
                    $lateComersList->push($empRecord);
                }

                if ($lastDetail && $lastDetail->punch_out_time) {
                    $shift = $empRecord->policy->shiftPolicy->defaultShift ?? null;
                    if ($shift && $shift->end_time) {
                        $outTime = \Carbon\Carbon::parse($lastDetail->punch_out_time)->format('H:i:s');
                        if ($outTime < $shift->end_time) {
                            $earlyGoersCount++;
                            $earlyGoersList->push($empRecord);
                        }
                    }
                }
            } else {
                $empRecord->time_in = '-';
                $empRecord->time_out = '-';
            }
        }
        
        $lateComersList = $lateComersList->take($topX);
        $earlyGoersList = $earlyGoersList->take($topX);

        $onTimeEarly = max(0, $presentCount - $earlyGoersCount);
        $earlyGoersData = [$onTimeEarly, $earlyGoersCount];

        // Combine Absentees and No Shows and Pending for the new requested tabs
        // The user asked for "ABSENTS & NO SHOWS" and "Pending" in the lists
        $absentsAndNoShowsIds = array_merge($absentUserIds, $noShowUserIds, $pendingUserIds);
        $topAbsentees = $employeesWithPolicy->whereIn('user_id', $absentsAndNoShowsIds)->take($topX)->values();
        
        // Also create a list for pending
        $pendingList = $employeesWithPolicy->whereIn('user_id', $pendingUserIds)->take($topX)->values();

        return view('dashboards.attendance', compact(
            'dateFilter', 'locationId', 'departmentId', 'topX',
            'locations', 'departments',
            'attendanceData', 'lateComersData', 'earlyGoersData',
            'topAbsentees', 'leavesList', 'lateComersList', 'earlyGoersList', 'pendingList'
        ));
    }
}

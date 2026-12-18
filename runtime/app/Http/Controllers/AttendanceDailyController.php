<?php

namespace App\Http\Controllers;

use App\Models\AttendanceDaily;
use App\Models\AttendanceDailyDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceDailyController extends Controller
{
    /**
     * Display the Daily Punches view with filters.
     */
    public function dailyPunches(Request $request)
    {
        $data = $this->getFilteredAttendanceData($request);

        return view('admin.employee.attendance.daily_punches', $data);
    }

    /**
     * Display the Daily Attendance view with timeline.
     */
    public function dailyAttendance(Request $request)
    {
        $data = $this->getFilteredAttendanceData($request);

        return view('admin.employee.attendance.daily', $data);
    }

    /**
     * Display the Monthly Attendance view with calendar.
     */
    public function monthlyAttendance(Request $request)
    {
        $businessUnits = \App\Models\BusinessUnit::all();
        $locations = \App\Models\Location::all();
        $costCenters = \App\Models\CostCenter::all();
        $departments = \App\Models\Department::all();

        $monthYear = $request->input('month_year', date('Y-m')); // e.g. 2026-05
        $employeeId = $request->input('employee_id');

        $query = \App\Models\Employee::with(['user', 'designationInfo', 'workProfiles.designation', 'workProfiles.location', 'workProfiles.costCenter', 'workProfiles.department', 'policy.weekOffPolicy']);

        // Apply Filters
        if ($request->filled('business_unit_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }
        if ($request->filled('location_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }
        if ($request->filled('cost_center_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }
        if ($request->filled('department_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $employees = $query->get();

        $selectedEmployee = null;
        $attendances = collect();

        if ($employeeId) {
            $selectedEmployee = $employees->firstWhere('user_id', $employeeId);
            
            if ($selectedEmployee) {
                $year = substr($monthYear, 0, 4);
                $month = substr($monthYear, 5, 2);
                
                $attendances = AttendanceDaily::with('details')
                    ->where('employee_id', $employeeId)
                    ->whereYear('attendance_date', $year)
                    ->whereMonth('attendance_date', $month)
                    ->get()
                    ->keyBy(function($item) {
                        return \Carbon\Carbon::parse($item->attendance_date)->format('Y-m-d');
                    });
            }
        }
        
        $shiftPolicies = \App\Models\ShiftPolicy::all()->keyBy('id');
        $shifts = \App\Models\Shift::all()->keyBy('id');
        $leaveTypes = \App\Models\LeaveType::where('status', 'active')->get();
        
        list($year, $month) = explode('-', $monthYear);
        $holidays = \App\Models\Holiday::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->pluck('holiday_name', 'date');
            
        $defaultWeekOffPolicy = \App\Models\WeekOffPolicy::where('is_default', true)->first();

        return view('admin.employee.attendance.monthly', compact(
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'employees',
            'monthYear',
            'employeeId',
            'selectedEmployee',
            'attendances',
            'shiftPolicies',
            'shifts',
            'leaveTypes',
            'holidays',
            'defaultWeekOffPolicy'
        ));
    }

    private function getFilteredAttendanceData(Request $request)
    {
        $businessUnits = \App\Models\BusinessUnit::all();
        $locations = \App\Models\Location::all();
        $costCenters = \App\Models\CostCenter::all();
        $departments = \App\Models\Department::all();

        $date = $request->input('date', date('Y-m-d'));
        $statusFilter = $request->input('status_filter', 'all'); // all, late, absent, no_punches
        $sortBy = $request->input('sort_by', 'recent_punch'); // Default: recent_punch

        $businessId = \Illuminate\Support\Facades\Auth::user()->active_business_id ?? null;

        $query = \App\Models\Employee::with(['user', 'designationInfo', 'workProfiles.designation', 'workProfiles.location', 'workProfiles.costCenter', 'workProfiles.department', 'policy.shiftPolicy.defaultShift']);

        if ($businessId) {
            $query->where('business_id', $businessId);
        }

        // Apply Filters
        if ($request->filled('business_unit_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }
        if ($request->filled('location_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }
        if ($request->filled('cost_center_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }
        if ($request->filled('department_id')) {
            $query->whereHas('workProfiles', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        if ($request->filled('employee_search')) {
            $search = $request->employee_search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->get();

        // Now, let's fetch attendance for these employees on the given date
        $userIds = $employees->pluck('user_id')->filter()->toArray();

        $attendances = AttendanceDaily::with('details')
            ->whereIn('employee_id', $userIds)
            ->whereDate('attendance_date', $date)
            ->get()
            ->keyBy('employee_id');

        $defaultShift = $businessId ? \App\Models\Shift::where('business_id', $businessId)->where('is_default', true)->first() : null;

        // Filter and enrich employees
        $filteredEmployees = collect();

        foreach ($employees as $employee) {
            $userId = $employee->user_id;
            $attendance = $attendances->get($userId);

            // Compute late status if not already set but punches exist
            if ($attendance && $attendance->details->isNotEmpty()) {
                $firstPunch = $attendance->details->sortBy('punch_in_time')->first();
                if ($firstPunch && $firstPunch->punch_in_time && !$attendance->is_late) {
                    $shift = $employee->policy?->shiftPolicy?->defaultShift ?? $defaultShift;
                    if ($shift && $shift->start_time) {
                        $shiftStart = \Carbon\Carbon::parse($date . ' ' . $shift->start_time);
                        $graceMinutes = (int)($shift->grace_time_minutes ?? 0);
                        $cutoff = (clone $shiftStart)->addMinutes($graceMinutes);
                        $punchInTime = \Carbon\Carbon::parse($firstPunch->punch_in_time);

                        if ($punchInTime->gt($cutoff)) {
                            $lateMinutes = (int)$shiftStart->diffInMinutes($punchInTime);
                            $attendance->is_late = true;
                            $attendance->late_minutes = $lateMinutes;
                            $attendance->update([
                                'is_late' => true,
                                'late_minutes' => $lateMinutes,
                            ]);
                        }
                    }
                }
            }

            $include = false;

            if ($statusFilter === 'all') {
                $include = true;
            } elseif ($statusFilter === 'late') {
                if ($attendance && $attendance->is_late) {
                    $include = true;
                }
            } elseif ($statusFilter === 'absent') {
                if ($attendance && strtolower($attendance->status) === 'absent') {
                    $include = true;
                }
            } elseif ($statusFilter === 'no_punches') {
                // No punch implies either no attendance record or details are empty
                if (!$attendance || $attendance->details->isEmpty()) {
                    $include = true;
                }
            }

            if ($include) {
                // Calculate latest punch timestamp and format for display
                $latestPunchTime = null;
                $latestPunchFormatted = null;
                $isRecent = false;

                if ($attendance && $attendance->details->isNotEmpty()) {
                    $latestPunchTime = $attendance->details->max(function($d) {
                        return $d->punch_out_time ?: $d->punch_in_time;
                    });

                    if ($latestPunchTime) {
                        $pCarbon = \Carbon\Carbon::parse($latestPunchTime);
                        $latestPunchFormatted = $pCarbon->format('h:i A');
                        if ($pCarbon->isToday() && $pCarbon->diffInHours(now()) < 3) {
                            $isRecent = true;
                        }
                    }
                }

                $filteredEmployees->push((object)[
                    'employee' => $employee,
                    'attendance' => $attendance,
                    'latest_punch' => $latestPunchTime,
                    'latest_punch_time' => $latestPunchFormatted,
                    'is_recent' => $isRecent,
                ]);
            }
        }

        // Sort based on sort_by
        if ($sortBy === 'recent_punch') {
            // Newest punch at the top! Employees without punches go to the bottom.
            $filteredEmployees = $filteredEmployees->sort(function ($a, $b) {
                $timeA = $a->latest_punch ? strtotime($a->latest_punch) : 0;
                $timeB = $b->latest_punch ? strtotime($b->latest_punch) : 0;

                if ($timeA === $timeB) {
                    return strcmp($a->employee->first_name, $b->employee->first_name);
                }
                return $timeB <=> $timeA; // DESC
            })->values();
        } elseif ($sortBy === 'late_first') {
            // Late comers first (highest late minutes first)
            $filteredEmployees = $filteredEmployees->sort(function ($a, $b) {
                $lateA = ($a->attendance && $a->attendance->is_late) ? (int)($a->attendance->late_minutes ?: 1) : 0;
                $lateB = ($b->attendance && $b->attendance->is_late) ? (int)($b->attendance->late_minutes ?: 1) : 0;

                if ($lateA === $lateB) {
                    $timeA = $a->latest_punch ? strtotime($a->latest_punch) : 0;
                    $timeB = $b->latest_punch ? strtotime($b->latest_punch) : 0;
                    return $timeB <=> $timeA;
                }
                return $lateB <=> $lateA; // DESC
            })->values();
        } elseif ($sortBy === 'first_punch_asc') {
            // Early punch in first (09:00 AM, 09:15 AM)
            $filteredEmployees = $filteredEmployees->sort(function ($a, $b) {
                $firstA = ($a->attendance && $a->attendance->details->isNotEmpty()) ? strtotime($a->attendance->details->first()->punch_in_time) : PHP_INT_MAX;
                $firstB = ($b->attendance && $b->attendance->details->isNotEmpty()) ? strtotime($b->attendance->details->first()->punch_in_time) : PHP_INT_MAX;
                return $firstA <=> $firstB;
            })->values();
        } elseif ($sortBy === 'name') {
            $filteredEmployees = $filteredEmployees->sortBy(function ($item) {
                return strtolower($item->employee->first_name . ' ' . $item->employee->last_name);
            })->values();
        } elseif ($sortBy === 'code') {
            $filteredEmployees = $filteredEmployees->sortBy(function ($item) {
                return strtolower($item->employee->employee_code);
            })->values();
        }

        // Paginate manually since we filtered a collection
        $perPage = 20;
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
            $filteredEmployees->forPage($page, $perPage),
            $filteredEmployees->count(),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        $shifts = \App\Models\Shift::all()->keyBy('id');
        $shiftPolicies = \App\Models\ShiftPolicy::all()->keyBy('id');

        return compact(
            'paginatedItems',
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'date',
            'statusFilter',
            'sortBy',
            'shifts',
            'shiftPolicies'
        );
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = AttendanceDaily::with([
            'employee',
            'business',
            'details'
        ])
        ->latest()
        ->paginate(20);

        return view(
            'admin.employee.attendance.index',
            compact('attendances')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.employee.attendance.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required',
            'employee_id' => 'required',
            'attendance_date' => 'required|date',
            'day' => 'required',
            'status' => 'required'
        ]);

        DB::beginTransaction();

        try {

            $attendance = AttendanceDaily::create([
                'business_id' => $request->business_id,
                'employee_id' => $request->employee_id,
                'attendance_date' => $request->attendance_date,
                'day' => $request->day,
                'status' => $request->status,
                'working_time_for_day' => $request->working_time_for_day ?? 0,
                'total_working_time' => $request->total_working_time ?? 0,
                'is_late' => $request->is_late ?? false,
                'late_minutes' => $request->late_minutes ?? 0,
                'remark' => $request->remark
            ]);

            $attendance->details()->create([
                'business_id' => $request->business_id,
                'employee_id' => $request->employee_id,

                'punch_in_time' => $request->punch_in_time,
                'punch_out_time' => $request->punch_out_time,

                'punch_in_location' => $request->punch_in_location,
                'punch_out_location' => $request->punch_out_location,

                'punch_in_latitude' => $request->punch_in_latitude,
                'punch_in_longitude' => $request->punch_in_longitude,

                'punch_out_latitude' => $request->punch_out_latitude,
                'punch_out_longitude' => $request->punch_out_longitude,

                'device_name' => $request->device_name,
                'ip_address' => request()->ip(),

                'total_working_time' => $request->total_working_time ?? 0,

                'status_daily' => $request->status_daily,

                'remark' => $request->remark
            ]);

            DB::commit();

            return redirect()
                ->route('attendance.index')
                ->with('success', 'Attendance added successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $attendance = AttendanceDaily::with([
            'employee',
            'business',
            'details'
        ])->findOrFail($id);

        return view(
            'admin.employee.attendance.show',
            compact('attendance')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $attendance = AttendanceDaily::with('details')
            ->findOrFail($id);

        return view(
            'admin.employee.attendance.edit',
            compact('attendance')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $attendance = AttendanceDaily::findOrFail($id);

        $request->validate([
            'business_id' => 'required',
            'employee_id' => 'required',
            'attendance_date' => 'required|date',
            'day' => 'required',
            'status' => 'required'
        ]);

        DB::beginTransaction();

        try {

            $attendance->update([
                'business_id' => $request->business_id,
                'employee_id' => $request->employee_id,
                'attendance_date' => $request->attendance_date,
                'day' => $request->day,
                'status' => $request->status,
                'working_time_for_day' => $request->working_time_for_day ?? 0,
                'total_working_time' => $request->total_working_time ?? 0,
                'is_late' => $request->is_late ?? false,
                'late_minutes' => $request->late_minutes ?? 0,
                'remark' => $request->remark
            ]);

            if ($attendance->details()->exists()) {

                $attendance->details()->update([
                    'business_id' => $request->business_id,
                    'employee_id' => $request->employee_id,

                    'punch_in_time' => $request->punch_in_time,
                    'punch_out_time' => $request->punch_out_time,

                    'punch_in_location' => $request->punch_in_location,
                    'punch_out_location' => $request->punch_out_location,

                    'punch_in_latitude' => $request->punch_in_latitude,
                    'punch_in_longitude' => $request->punch_in_longitude,

                    'punch_out_latitude' => $request->punch_out_latitude,
                    'punch_out_longitude' => $request->punch_out_longitude,

                    'device_name' => $request->device_name,
                    'ip_address' => request()->ip(),

                    'total_working_time' => $request->total_working_time ?? 0,

                    'status_daily' => $request->status_daily,

                    'remark' => $request->remark
                ]);

            } else {

                $attendance->details()->create([
                    'business_id' => $request->business_id,
                    'employee_id' => $request->employee_id,

                    'punch_in_time' => $request->punch_in_time,
                    'punch_out_time' => $request->punch_out_time,

                    'punch_in_location' => $request->punch_in_location,
                    'punch_out_location' => $request->punch_out_location,

                    'punch_in_latitude' => $request->punch_in_latitude,
                    'punch_in_longitude' => $request->punch_in_longitude,

                    'punch_out_latitude' => $request->punch_out_latitude,
                    'punch_out_longitude' => $request->punch_out_longitude,

                    'device_name' => $request->device_name,
                    'ip_address' => request()->ip(),

                    'total_working_time' => $request->total_working_time ?? 0,

                    'status_daily' => $request->status_daily,

                    'remark' => $request->remark
                ]);
            }

            DB::commit();

            return redirect()
                ->route('attendance.index')
                ->with('success', 'Attendance updated successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $attendance = AttendanceDaily::findOrFail($id);
            $attendance->delete();

            return redirect()
                ->route('attendance.index')
                ->with('success', 'Attendance deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('attendance.index')
                ->with('error', 'Failed to delete attendance: ' . $e->getMessage());
        }
    }

    public function getPunchDetails(Request $request)
    {
        $employeeId = $request->employee_id;
        $date = $request->date;

        // Resolve user_id: employee_id can be employees.id or users.id
        $employee = \App\Models\Employee::find($employeeId);
        $userId = $employee ? $employee->user_id : $employeeId;

        $attendance = AttendanceDaily::where(function($q) use ($userId, $employeeId) {
                $q->where('employee_id', $userId)
                  ->orWhere('employee_id', $employeeId);
            })
            ->whereDate('attendance_date', $date)
            ->first();

        if (!$attendance) {
            return response()->json(['success' => true, 'data' => []]);
        }

        $details = $attendance->details()->orderBy('punch_in_time', 'asc')->get();
        
        $formatted = $details->map(function($d) {
            $isBiometric = !empty($d->device_name) || strtolower($d->punch_in_type ?? '') === 'biometric' || strtolower($d->punch_out_type ?? '') === 'biometric';
            $punchType = $d->punch_in_type ? ucfirst($d->punch_in_type) : ($d->device_name ? 'Biometric' : 'Web');

            return [
                'id' => $d->id,
                'punch_in_time' => $d->punch_in_time ? \Carbon\Carbon::parse($d->punch_in_time)->format('h:i:s A') : '--',
                'punch_out_time' => $d->punch_out_time ? \Carbon\Carbon::parse($d->punch_out_time)->format('h:i:s A') : '--',
                'device_name' => $d->device_name ?: ($isBiometric ? 'Biometric Machine' : 'Web / Manual'),
                'punch_method' => $isBiometric ? 'Biometric' : $punchType,
                'status_daily' => $d->status_daily ?: ($d->punch_out_time ? 'punched_out' : 'punched_in'),
                'total_working_time' => $d->total_working_time ? (floor($d->total_working_time / 60) . 'h ' . ($d->total_working_time % 60) . 'm') : '--',
            ];
        });

        return response()->json([
            'success' => true,
            'employee_name' => $employee ? trim($employee->first_name . ' ' . $employee->last_name) : null,
            'employee_code' => $employee ? $employee->employee_code : null,
            'attendance_date' => \Carbon\Carbon::parse($date)->format('d M, Y'),
            'attendance_status' => ucfirst($attendance->status ?? 'Present'),
            'total_working_time' => $attendance->total_working_time ? (floor($attendance->total_working_time / 60) . 'h ' . ($attendance->total_working_time % 60) . 'm') : '0:00',
            'data' => $formatted
        ]);
    }

    public function updatePunches(Request $request)
    {
        $request->validate([
            'attendance_id' => 'nullable|exists:attendance_dailies,id',
            'employee_id' => 'required_without:attendance_id',
            'attendance_date' => 'required_without:attendance_id',
            'status' => 'required|string',
            'punch_in_time' => 'nullable',
            'punch_out_time' => 'nullable',
        ]);

        $business_id = auth()->user()->business_id ?? 1; // Fallback if needed

        if ($request->attendance_id) {
            $attendance = AttendanceDaily::findOrFail($request->attendance_id);
            $attendance->update([
                'status' => $request->status
            ]);
        } else {
            $attendance = AttendanceDaily::create([
                'business_id' => $business_id,
                'employee_id' => $request->employee_id,
                'attendance_date' => $request->attendance_date,
                'day' => \Carbon\Carbon::parse($request->attendance_date)->format('l'),
                'status' => $request->status,
                'working_time_for_day' => 0,
                'total_working_time' => 0,
                'is_late' => false,
                'late_minutes' => 0,
            ]);
        }

        // Just mock updating details, or we can update the first and last
        // If they provided punch_in_time, we overwrite the first detail record (or create one)
        if ($request->punch_in_time) {
            $firstDetail = $attendance->details()->orderBy('id', 'asc')->first();
            if ($firstDetail) {
                // Prepend date to time to form datetime if required, but the DB field might just be time or datetime
                // Assuming the field is datetime based on previous usage
                $inTimeStr = $attendance->date . ' ' . $request->punch_in_time . ':00';
                $firstDetail->update(['punch_in_time' => $inTimeStr, 'device_name' => 'Manual']);
            }
        }

        if ($request->punch_out_time) {
            $lastDetail = $attendance->details()->orderBy('id', 'desc')->first();
            if ($lastDetail) {
                $outTimeStr = $attendance->date . ' ' . $request->punch_out_time . ':00';
                $lastDetail->update(['punch_out_time' => $outTimeStr, 'device_name' => 'Manual']);
            }
        }

        return redirect()->back()->with('success', 'Attendance punches updated successfully.');
    }

    public function exportTemplate(Request $request)
    {
        // Placeholder for exporting attendance Excel template using Maatwebsite\Excel
        // return \Excel::download(new \App\Exports\AttendanceTemplateExport, 'attendance_template.xlsx');
        return back()->with('info', 'Export Template feature will be available once the export class is generated.');
    }

    public function uploadExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);
        
        // Placeholder for uploading Excel using Maatwebsite\Excel
        // \Excel::import(new \App\Imports\AttendanceImport, $request->file('file'));
        
        return back()->with('info', 'Upload feature will be available once the import class is generated.');
    }

    public function downloadData(Request $request)
    {
        // Placeholder for downloading actual data
        return back()->with('info', 'Download Data feature will be available once the export class is generated.');
    }

    public function quickReplace(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'month_year' => 'required',
            'existing_status' => 'required',
            'new_status' => 'required'
        ]);

        $employee = \App\Models\Employee::findOrFail($request->employee_id);
        
        try {
            $date = \Carbon\Carbon::parse($request->month_year);
        } catch (\Exception $e) {
            $date = \Carbon\Carbon::createFromFormat('Y-m', $request->month_year);
        }

        $startDate = $date->copy()->startOfMonth();
        $endDate = $date->copy()->endOfMonth();

        $holidays = \App\Models\Holiday::where('business_id', $employee->business_id)
                        ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                        ->get();

        $leaves = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                        ->where('status', 'Approved')
                        ->where(function($q) use ($startDate, $endDate) {
                            $q->whereBetween('from_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                              ->orWhereBetween('to_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
                        })
                        ->get();

        // Fetch records using user_id!
        $records = \App\Models\AttendanceDaily::where('employee_id', $employee->user_id)
            ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get()->keyBy(function($item) { return $item->attendance_date->format('Y-m-d'); });

        $today = \Carbon\Carbon::today();
        $changedCount = 0;
        
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            $record = $records->get($dateStr);
            
            $currentStatus = 'Absent'; // Default
            
            if ($record) {
                $currentStatus = ucfirst(strtolower($record->status));
                if (strtolower($record->status) == 'half_day') $currentStatus = 'Half Day';
            } else {
                if ($currentDate->gt($today)) {
                    $currentDate->addDay();
                    continue;
                }
                
                $isHoliday = $holidays->firstWhere('date', $dateStr);
                $isLeave = $leaves->first(function($leave) use ($dateStr) {
                    return $dateStr >= $leave->from_date && $dateStr <= $leave->to_date;
                });
                
                $isWeekOff = $currentDate->isSunday(); // simplified week off check
                
                if ($isLeave) $currentStatus = 'Leave';
                elseif ($isHoliday) $currentStatus = 'Holiday';
                elseif ($isWeekOff) $currentStatus = 'Week Off';
            }
            
            if (strtolower($currentStatus) == strtolower($request->existing_status)) {
                if ($record) {
                    $record->status = $request->new_status;
                    $record->remark = 'Manually Updated';
                    $record->save();
                } else {
                    \App\Models\AttendanceDaily::create([
                        'business_id' => $employee->business_id,
                        'employee_id' => $employee->user_id, // Important: user_id
                        'attendance_date' => $dateStr,
                        'day' => $currentDate->format('l'),
                        'status' => $request->new_status,
                        'remark' => 'Manually Updated',
                        'working_time_for_day' => 480,
                        'total_working_time' => 480
                    ]);
                }
                $changedCount++;
            }
            
            $currentDate->addDay();
        }

        \App\Models\EmployeeActivityLog::create([
            'employee_id' => $employee->id,
            'action' => 'Quick Replace Attendance',
            'description' => "Replaced attendance status from {$request->existing_status} to {$request->new_status} for {$request->month_year}. Total {$changedCount} records updated.",
            'performed_by' => auth()->id() ?? $employee->id,
            'ip' => $request->ip()
        ]);

        return redirect()->back()->with('success', "Replaced attendance status successfully. {$changedCount} days updated.");
    }

    public function getDailyDetails(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date'
        ]);

        $employee = \App\Models\Employee::where('user_id', $request->employee_id)->first();
        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        // Determine Shift
        $shiftName = 'Default Shift';
        if ($employee->policy && $employee->policy->shiftPolicy && $employee->policy->shiftPolicy->defaultShift) {
            $shift = $employee->policy->shiftPolicy->defaultShift;
            $shiftName = $shift->name . ' (' . \Carbon\Carbon::parse($shift->start_time)->format('h:i A') . ' to ' . \Carbon\Carbon::parse($shift->end_time)->format('h:i A') . ')';
        }

        $record = \App\Models\AttendanceDaily::with('details')->where('employee_id', $request->employee_id)
                    ->where('attendance_date', $request->date)
                    ->first();

        $punches = [];
        if ($record && $record->details) {
            foreach ($record->details as $detail) {
                if ($detail->punch_in_time) {
                    $punches[] = [
                        'time' => \Carbon\Carbon::parse($detail->punch_in_time)->format('h:i A'), 
                        'type' => 'IN',
                        'lat' => $detail->punch_in_latitude,
                        'lng' => $detail->punch_in_longitude,
                        'raw_time' => \Carbon\Carbon::parse($detail->punch_in_time)->format('H:i:s')
                    ];
                }
                if ($detail->punch_out_time) {
                    $punches[] = [
                        'time' => \Carbon\Carbon::parse($detail->punch_out_time)->format('h:i A'), 
                        'type' => 'OUT',
                        'lat' => $detail->punch_out_latitude,
                        'lng' => $detail->punch_out_longitude,
                        'raw_time' => \Carbon\Carbon::parse($detail->punch_out_time)->format('H:i:s')
                    ];
                }
            }
        }
        
        $strikes = [];
        if (isset($shift) && count($punches) > 0) {
            $shiftStart = \Carbon\Carbon::parse($shift->start_time)->format('H:i:s');
            if ($punches[0]['raw_time'] > $shiftStart) {
                $strikes[] = ['id' => $record->id . '-late', 'name' => 'Late Coming'];
            }
        }

        // If no record, try to determine what the status should be
        $status = 'Absent';
        $systemRemarks = 'No attendance record found.';
        $internalRemarks = '';
        $halfDay = false;
        $overtimeHours = 0;
        $overtimeMinutes = 0;

        if ($record) {
            $status = $record->status;
            if (strtolower($status) == 'half_day') $status = 'Half Day';
            $systemRemarks = $record->remark ?? ($punches ? 'Present marked as punches were found.' : 'Absent marked by system.');
            $internalRemarks = $record->internal_remarks ?? '';
            $halfDay = ($record->status == 'Half Day') || $record->is_half_day; // if there is such flag
            $overtimeTotal = $record->overtime_minutes ?? 0;
            $overtimeHours = floor($overtimeTotal / 60);
            $overtimeMinutes = $overtimeTotal % 60;
        } else {
            // Check if holiday/leave
            $isHoliday = \App\Models\Holiday::where('business_id', $employee->business_id)->where('date', $request->date)->exists();
            $isLeave = \App\Models\LeaveRequest::where('employee_id', $employee->id)->where('status', 'Approved')
                            ->where('from_date', '<=', $request->date)->where('to_date', '>=', $request->date)->exists();
            if ($isLeave) { $status = 'Leave'; $systemRemarks = 'On approved leave.'; }
            elseif ($isHoliday) { $status = 'Holiday'; $systemRemarks = 'Public Holiday.'; }
            elseif (\Carbon\Carbon::parse($request->date)->isSunday()) { $status = 'Week Off'; $systemRemarks = 'Weekly Off.'; }
            elseif (\Carbon\Carbon::parse($request->date)->isFuture()) { $status = 'N/A'; $systemRemarks = 'Future date.'; }
        }

        return response()->json([
            'shift' => $shiftName,
            'status' => ucfirst($status),
            'system_remarks' => $systemRemarks,
            'internal_remarks' => $internalRemarks,
            'half_day' => $halfDay,
            'overtime_hours' => $overtimeHours,
            'overtime_minutes' => $overtimeMinutes,
            'punches' => $punches,
            'strikes' => $strikes
        ]);
    }

    public function updateDailyDetails(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'status' => 'required'
        ]);

        $employee = \App\Models\Employee::where('user_id', $request->employee_id)->firstOrFail();
        
        $record = \App\Models\AttendanceDaily::where('employee_id', $request->employee_id)
                    ->where('attendance_date', $request->date)
                    ->first();

        $oldStatus = $record ? $record->status : 'Absent';
        $newStatus = $request->status;

        if ($record) {
            $record->status = $newStatus;
            
            if (\Illuminate\Support\Facades\Schema::hasColumn('attendance_dailies', 'internal_remarks')) {
                $record->internal_remarks = $request->internal_remarks;
            }
            
            if ($request->has('overtime_hours') && $request->has('overtime_minutes')) {
                $record->overtime_minutes = (intval($request->overtime_hours) * 60) + intval($request->overtime_minutes);
            }
            
            $record->remark = 'Updated by HR/Admin';
            if($request->has('half_day') && $request->half_day == 'on') {
                $record->status = 'Half Day';
            }
            $record->save();
        } else {
            $finalStatus = $newStatus;
            if($request->has('half_day') && $request->half_day == 'on') {
                $finalStatus = 'Half Day';
            }
            
            $overtimeMins = 0;
            if ($request->has('overtime_hours') && $request->has('overtime_minutes')) {
                $overtimeMins = (intval($request->overtime_hours) * 60) + intval($request->overtime_minutes);
            }
            
            // Create record
            \App\Models\AttendanceDaily::create([
                'business_id' => $employee->business_id,
                'employee_id' => $employee->user_id,
                'attendance_date' => $request->date,
                'day' => \Carbon\Carbon::parse($request->date)->format('l'),
                'status' => $finalStatus,
                'remark' => 'Updated by HR/Admin',
                'working_time_for_day' => 480,
                'total_working_time' => 480,
                'overtime_minutes' => $overtimeMins
            ]);
        }

        \App\Models\EmployeeActivityLog::create([
            'employee_id' => $employee->id,
            'action' => 'Daily Attendance Update',
            'description' => "Updated attendance on {$request->date} from {$oldStatus} to {$newStatus}.",
            'performed_by' => auth()->id() ?? $employee->id,
            'ip' => $request->ip()
        ]);

        return response()->json(['success' => true]);
    }

    public function addTimePunch(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'punch_date' => 'required|date',
            'punch_hour' => 'required',
            'punch_minute' => 'required',
        ]);

        $employee = \App\Models\Employee::where('user_id', $request->employee_id)->firstOrFail();
        $datetime = $request->punch_date . ' ' . $request->punch_hour . ':' . $request->punch_minute . ':00';

        $attendance = \App\Models\AttendanceDaily::firstOrCreate(
            [
                'employee_id' => $request->employee_id,
                'attendance_date' => $request->punch_date
            ],
            [
                'business_id' => $employee->business_id,
                'day' => \Carbon\Carbon::parse($request->punch_date)->format('l'),
                'status' => 'Present',
                'remark' => 'Created via Manual Punch',
                'working_time_for_day' => 480,
                'total_working_time' => 0
            ]
        );

        // Figure out if this is punch in or out
        $lastDetail = \App\Models\AttendanceDailyDetail::where('attendance_daily_id', $attendance->id)->orderBy('id', 'desc')->first();

        if ($lastDetail && $lastDetail->status_daily == 'punched_in') {
            $lastDetail->update([
                'punch_out_time' => $datetime,
                'punch_out_type' => 'manual',
                'status_daily' => 'punched_out',
                'remark' => $request->punch_remarks ?? 'Manual Punch Out',
            ]);
            
            $minutes = \Carbon\Carbon::parse($lastDetail->punch_in_time)->diffInMinutes($datetime);
            $lastDetail->update(['total_working_time' => $minutes]);
            $attendance->increment('total_working_time', $minutes);
        } else {
            \App\Models\AttendanceDailyDetail::create([
                'attendance_daily_id' => $attendance->id,
                'business_id' => $employee->business_id,
                'employee_id' => $request->employee_id,
                'punch_in_time' => $datetime,
                'punch_in_type' => 'manual',
                'status_daily' => 'punched_in',
                'remark' => $request->punch_remarks ?? 'Manual Punch In',
            ]);
        }

        \App\Models\EmployeeActivityLog::create([
            'employee_id' => $employee->id,
            'action' => 'Manual Time Punch',
            'description' => "Added manual time punch for {$datetime}.",
            'performed_by' => auth()->id() ?? $employee->id,
            'ip' => $request->ip()
        ]);

        return response()->json(['success' => true, 'message' => 'Punch added successfully.']);
    }
}
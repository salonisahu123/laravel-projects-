<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Location;
use App\Models\CostCenter;
use App\Models\Department;
use App\Models\AttendanceDaily;
use App\Models\EmployeeStrike;
use App\Models\TimeRule;
use App\Models\StrikeRule;
use App\Models\BusinessUnit;
use App\Models\SalaryComponent;
use App\Models\AttendanceDailyDetail;
use App\Exports\AttendanceRegisterExport;
use App\Exports\TimeRulesRegisterExport;
use App\Exports\StrikeRegisterExport;
use App\Exports\TravelRegisterExport;
use App\Exports\DailyAttendanceExport;
use App\Exports\PunchDetailsExport;
use App\Exports\ManualUpdatesExport;
use App\Models\ManualAttendance;
use App\Models\ManualAttendanceHistory;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceReportController extends Controller
{
    public function attendanceRegister(Request $request)
    {
        $businessId = session('active_business_id') ?? auth()->user()?->active_business_id ?? auth()->user()?->business_id;

        $locationsQuery = Location::orderBy('name');
        $costCentersQuery = CostCenter::orderBy('name');
        $departmentsQuery = Department::orderBy('name');
        $employeesQuery = Employee::orderBy('first_name');

        if ($businessId) {
            $locationsQuery->where('business_id', $businessId);
            $costCentersQuery->where('business_id', $businessId);
            $departmentsQuery->where('business_id', $businessId);
            $employeesQuery->where('business_id', $businessId);
        }

        $locations = $locationsQuery->get();
        $costCenters = $costCentersQuery->get();
        $departments = $departmentsQuery->get();
        $employeesList = $employeesQuery->get(['id', 'first_name', 'last_name', 'employee_code']);

        // Handle Date Range (support 'from_date', 'to_date', and 'date_range')
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($request->filled('date_range')) {
            $parts = explode(' to ', $request->date_range);
            if (count($parts) === 2) {
                $fromDate = Carbon::parse(trim($parts[0]))->format('Y-m-d');
                $toDate = Carbon::parse(trim($parts[1]))->format('Y-m-d');
            } elseif (count($parts) === 1) {
                $fromDate = Carbon::parse(trim($parts[0]))->format('Y-m-d');
                $toDate = $fromDate;
            }
        }

        if ($fromDate) {
            $fromDate = Carbon::parse($fromDate)->format('Y-m-d');
        } else {
            $fromDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        }

        if ($toDate) {
            $toDate = Carbon::parse($toDate)->format('Y-m-d');
        } else {
            $toDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        // Build Employee query
        $query = Employee::query()->with([
            'workProfiles.location', 
            'workProfiles.department',
            'workProfiles.designation'
        ]);

        if ($businessId) {
            $query->where('business_id', $businessId);
        }

        $workProfileFilters = ['location_id', 'cost_center_id', 'department_id'];
        foreach ($workProfileFilters as $filter) {
            if ($request->filled($filter) && $request->$filter !== 'All' && $request->$filter !== '') {
                $query->whereHas('workProfiles', function($q) use ($filter, $request) {
                    $q->where($filter, $request->$filter);
                });
            }
        }

        if ($request->filled('employee_id') && $request->employee_id !== 'All' && $request->employee_id !== '') {
            $query->where('id', $request->employee_id);
        }

        $recordStatus = $request->input('record_status', 'all');
        if ($recordStatus === 'active') {
            $query->where('status', 'active');
        } elseif ($recordStatus === 'inactive') {
            $query->where('status', '!=', 'active');
        }

        $isDownload = $request->input('action') === 'download' || $request->has('download');

        // If downloading, get all records; if viewing, paginate for ultra-fast UI rendering
        if ($isDownload) {
            $employees = $query->orderBy('first_name')->get();
            $paginatedEmployees = null;
        } else {
            $paginatedEmployees = $query->orderBy('first_name')->paginate(50)->withQueryString();
            $employees = $paginatedEmployees->items();
        }

        $period = CarbonPeriod::create($fromDate, $toDate);
        $dates = [];
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        $showPunches = $request->boolean('show_punches');
        $showStrikes = $request->boolean('show_strikes');
        $showSummary = $request->boolean('show_summary', true);

        // Preload attendances with both employee.id and employee.user_id
        $empIds = collect($employees)->pluck('id')->filter()->toArray();
        $userIds = collect($employees)->pluck('user_id')->filter()->toArray();
        $allIds = array_unique(array_merge($empIds, $userIds));

        $attendances = AttendanceDaily::with('details')
            ->whereIn('employee_id', $allIds)
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->get();

        $attendanceMap = [];
        foreach ($attendances as $att) {
            $rawDate = substr($att->getRawOriginal('attendance_date') ?? $att->attendance_date, 0, 10);
            $attendanceMap[$att->employee_id . '_' . $rawDate] = $att;
        }

        // Preload Holidays
        $holidaysQuery = \App\Models\Holiday::whereBetween('date', [$fromDate, $toDate]);
        if ($businessId) {
            $holidaysQuery->where('business_id', $businessId);
        }
        $holidays = $holidaysQuery->get()->keyBy(function($item) {
            return substr($item->getRawOriginal('date') ?? $item->date, 0, 10);
        });

        // Preload Approved Leave Requests
        $leavesMap = [];
        if (!empty($allIds)) {
            $leaveRequests = \App\Models\LeaveRequest::with('leaveType')
                ->where(function($q) use ($allIds) {
                    $q->whereIn('employee_id', $allIds);
                })
                ->where('status', 'approved')
                ->where(function($q) use ($fromDate, $toDate) {
                    $q->whereBetween('from_date', [$fromDate, $toDate])
                      ->orWhereBetween('to_date', [$fromDate, $toDate])
                      ->orWhere(function($sub) use ($fromDate, $toDate) {
                          $sub->where('from_date', '<=', $fromDate)->where('to_date', '>=', $toDate);
                      });
                })
                ->get();

            foreach ($leaveRequests as $lr) {
                $lrFrom = Carbon::parse($lr->from_date)->format('Y-m-d');
                $lrTo = Carbon::parse($lr->to_date)->format('Y-m-d');
                $lrPeriod = CarbonPeriod::create($lrFrom, $lrTo);
                foreach ($lrPeriod as $lDate) {
                    $dStr = $lDate->format('Y-m-d');
                    $leavesMap[$lr->employee_id . '_' . $dStr] = $lr;
                }
            }
        }

        // Preload strikes
        $strikes = [];
        if ($showStrikes && !empty($allIds)) {
            $strikeRecords = EmployeeStrike::whereIn('employee_id', $allIds)
                ->whereBetween('strike_date', [$fromDate, $toDate])
                ->get();
            foreach ($strikeRecords as $sr) {
                $rawDate = substr($sr->getRawOriginal('strike_date') ?? $sr->strike_date, 0, 10);
                $strikes[$sr->employee_id . '_' . $rawDate] = $sr;
            }
        }

        $reportData = [];

        foreach ($employees as $employee) {
            $empData = [
                'employee' => $employee,
                'attendance' => [],
                'summary' => [
                    'present' => 0.0,
                    'absent' => 0.0,
                    'week_off' => 0.0,
                    'holiday' => 0.0,
                    'comp_off' => 0,
                    'casual_leave' => 0,
                    'unpaid_leave' => 0,
                    'tour_training' => 0,
                    'paid_days' => 0.0,
                    'late' => 0,
                    'strikes' => 0,
                ]
            ];

            foreach ($dates as $date) {
                $carbonDate = Carbon::parse($date);
                $isSunday = $carbonDate->isSunday();
                $isHoliday = isset($holidays[$date]);

                $dailyRecord = $attendanceMap[$employee->id . '_' . $date] ?? ($attendanceMap[$employee->user_id . '_' . $date] ?? null);
                $strikeRecord = $strikes[$employee->id . '_' . $date] ?? ($strikes[$employee->user_id . '_' . $date] ?? null);
                $leaveRecord = $leavesMap[$employee->id . '_' . $date] ?? ($leavesMap[$employee->user_id . '_' . $date] ?? null);

                $status = 'A';
                $punches = [];
                $isLate = false;
                $lateCode = '';

                if ($dailyRecord) {
                    $rawStatus = strtolower(trim($dailyRecord->status ?? ''));
                    
                    if (in_array($rawStatus, ['present', 'punched_in', 'punched_out', 'present (late)'])) {
                        $status = 'P';
                        $empData['summary']['present'] += 1.0;
                    } elseif (in_array($rawStatus, ['half_day', 'half day', 'hd', 'p/a'])) {
                        $status = 'P/A';
                        $empData['summary']['present'] += 0.5;
                        $empData['summary']['absent'] += 0.5;
                    } elseif (in_array($rawStatus, ['week off', 'wo', 'weekly_off', 'w'])) {
                        $status = 'W';
                        $empData['summary']['week_off'] += 1.0;
                    } elseif (in_array($rawStatus, ['holiday', 'h'])) {
                        $status = 'H';
                        $empData['summary']['holiday'] += 1.0;
                    } elseif (in_array($rawStatus, ['casual_leave', 'cl', 'casual leave'])) {
                        $status = 'CL';
                        $empData['summary']['casual_leave'] += 1;
                    } elseif (in_array($rawStatus, ['comp_off', 'co', 'comp off'])) {
                        $status = 'CO';
                        $empData['summary']['comp_off'] += 1;
                    } elseif (in_array($rawStatus, ['tour', 'training', 't', 'tour / training'])) {
                        $status = 'T';
                        $empData['summary']['tour_training'] += 1;
                    } elseif (in_array($rawStatus, ['unpaid_leave', 'ul', 'lwp'])) {
                        $status = 'UL';
                        $empData['summary']['unpaid_leave'] += 1;
                    } elseif (in_array($rawStatus, ['leave', 'l', 'on_leave'])) {
                        $status = 'CL';
                        $empData['summary']['casual_leave'] += 1;
                    } elseif (in_array($rawStatus, ['absent', 'a'])) {
                        $status = 'A';
                        $empData['summary']['absent'] += 1.0;
                    } else {
                        // Check if Sunday or Holiday
                        if ($isSunday) {
                            $status = 'W';
                            $empData['summary']['week_off'] += 1.0;
                        } elseif ($isHoliday) {
                            $status = 'H';
                            $empData['summary']['holiday'] += 1.0;
                        } else {
                            $status = strtoupper(substr($rawStatus, 0, 2)) ?: 'A';
                            $empData['summary']['absent'] += 1.0;
                        }
                    }

                    if ($dailyRecord->is_late || $dailyRecord->late_minutes > 0 || str_contains($rawStatus, 'late')) {
                        $isLate = true;
                        $lateCode = 'LC';
                        $empData['summary']['late']++;
                    }

                    if ($showPunches && $dailyRecord->details && $dailyRecord->details->isNotEmpty()) {
                        foreach ($dailyRecord->details as $detail) {
                            $in = $detail->punch_in_time ? Carbon::parse($detail->punch_in_time)->timezone('Asia/Kolkata')->format('H:i') : '--:--';
                            $out = $detail->punch_out_time ? Carbon::parse($detail->punch_out_time)->timezone('Asia/Kolkata')->format('H:i') : '--:--';
                            $punches[] = $in . ' - ' . $out;
                        }
                    }
                } else {
                    // No daily punch record exists
                    if ($leaveRecord) {
                        $leaveTypeName = strtolower($leaveRecord->leaveType->name ?? '');
                        if (str_contains($leaveTypeName, 'casual')) {
                            $status = 'CL';
                            $empData['summary']['casual_leave'] += 1;
                        } elseif (str_contains($leaveTypeName, 'comp')) {
                            $status = 'CO';
                            $empData['summary']['comp_off'] += 1;
                        } elseif (str_contains($leaveTypeName, 'tour') || str_contains($leaveTypeName, 'training')) {
                            $status = 'T';
                            $empData['summary']['tour_training'] += 1;
                        } elseif (str_contains($leaveTypeName, 'unpaid') || str_contains($leaveTypeName, 'without pay')) {
                            $status = 'UL';
                            $empData['summary']['unpaid_leave'] += 1;
                        } else {
                            $status = 'CL';
                            $empData['summary']['casual_leave'] += 1;
                        }
                    } elseif ($isHoliday) {
                        $status = 'H';
                        $empData['summary']['holiday'] += 1.0;
                    } elseif ($isSunday) {
                        $status = 'W';
                        $empData['summary']['week_off'] += 1.0;
                    } else {
                        $status = 'A';
                        $empData['summary']['absent'] += 1.0;
                    }
                }

                $hasStrike = !empty($strikeRecord);
                if ($hasStrike) {
                    $empData['summary']['strikes']++;
                }

                $empData['attendance'][$date] = [
                    'status' => $status,
                    'punches' => $punches,
                    'is_late' => $isLate,
                    'late_code' => $lateCode,
                    'has_strike' => $hasStrike
                ];
            }

            // Total Paid Days = Presents + Week Offs + Holidays + Comp Off + Casual Leave + Tour/Training
            $empData['summary']['paid_days'] = $empData['summary']['present'] 
                + $empData['summary']['week_off'] 
                + $empData['summary']['holiday'] 
                + $empData['summary']['comp_off'] 
                + $empData['summary']['casual_leave'] 
                + $empData['summary']['tour_training'];

            $reportData[] = $empData;
        }

        // Return Excel Download if requested
        if ($isDownload) {
            $fileName = 'Attendance_Register_' . $fromDate . '_to_' . $toDate . '.xlsx';
            return Excel::download(
                new AttendanceRegisterExport($reportData, $dates, $showSummary, $showPunches, $showStrikes),
                $fileName
            );
        }

        return view('admin.report.attendance_register.index', compact(
            'locations', 'costCenters', 'departments', 'employeesList',
            'fromDate', 'toDate', 'dates', 'reportData',
            'showPunches', 'showStrikes', 'showSummary', 'paginatedEmployees'
        ));
    }

    /**
     * Time Rules Register Report
     */
    public function timeRulesRegister(Request $request)
    {
        $locations = Location::orderBy('name')->get();
        $costCenters = CostCenter::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $employeesList = Employee::orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']);

        // Month parsing
        $monthInput = $request->input('month');
        if ($monthInput) {
            try {
                $monthDate = Carbon::parse($monthInput);
            } catch (\Exception $e) {
                $monthDate = Carbon::now();
            }
        } else {
            // Default to Sep 2026 or Oct 2026 based on data
            $hasSep = AttendanceDaily::whereBetween('attendance_date', ['2026-09-01', '2026-09-30'])->exists();
            $monthDate = $hasSep ? Carbon::parse('2026-09-01') : Carbon::now()->startOfMonth();
        }

        $fromDate = $monthDate->copy()->startOfMonth()->format('Y-m-d');
        $toDate = $monthDate->copy()->endOfMonth()->format('Y-m-d');
        $monthText = strtoupper($monthDate->format('M-Y'));

        // Query employees
        $query = Employee::query()->with(['workProfiles.location', 'workProfiles.department']);

        $workProfileFilters = ['location_id', 'cost_center_id', 'department_id'];
        foreach ($workProfileFilters as $filter) {
            if ($request->filled($filter) && $request->$filter !== 'All' && $request->$filter !== '') {
                $query->whereHas('workProfiles', function($q) use ($filter, $request) {
                    $q->where($filter, $request->$filter);
                });
            }
        }

        if ($request->filled('employee_id') && $request->employee_id !== 'All' && $request->employee_id !== '') {
            $query->where('id', $request->employee_id);
        }

        $isExportExcel = $request->input('action') === 'export_excel';
        $isExportPdf = $request->input('action') === 'export_pdf';

        if ($isExportExcel || $isExportPdf) {
            $employees = $query->orderBy('first_name')->get();
            $paginatedEmployees = null;
        } else {
            $paginatedEmployees = $query->orderBy('first_name')->paginate(20)->withQueryString();
            $employees = $paginatedEmployees->items();
        }

        // Active Time Rules
        $rules = TimeRule::where('is_active', 1)->get();

        // Preload attendances
        $empIds = collect($employees)->pluck('id')->filter()->toArray();
        $userIds = collect($employees)->pluck('user_id')->filter()->toArray();
        $allIds = array_unique(array_merge($empIds, $userIds));

        $attendances = AttendanceDaily::with('details')
            ->whereIn('employee_id', $allIds)
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->get();

        $attendanceMap = [];
        foreach ($attendances as $att) {
            $rawDate = substr($att->getRawOriginal('attendance_date'), 0, 10);
            $attendanceMap[$att->employee_id . '_' . $rawDate][] = $att;
        }

        $reportData = [];

        foreach ($employees as $emp) {
            $hits = [];

            // Check each day of the month
            $period = CarbonPeriod::create($fromDate, $toDate);
            foreach ($period as $dt) {
                $dateStr = $dt->format('Y-m-d');
                $records = $attendanceMap[$emp->id . '_' . $dateStr] ?? ($attendanceMap[$emp->user_id . '_' . $dateStr] ?? []);

                foreach ($records as $att) {
                    $detail = $att->details->first();
                    $inTimeStr = $detail && $detail->punch_in_time ? Carbon::parse($detail->punch_in_time)->timezone('Asia/Kolkata')->format('H:i') : null;
                    $outTimeStr = $detail && $detail->punch_out_time ? Carbon::parse($detail->punch_out_time)->timezone('Asia/Kolkata')->format('H:i') : null;

                    if (!$inTimeStr) continue;

                    $actualTiming = $inTimeStr . ' - ' . ($outTimeStr ?? '');

                    // Shift timing (default 09:30 - 18:30 Morning Shift)
                    $shiftStartMins = 9 * 60 + 30; // 09:30
                    list($inH, $inM) = explode(':', $inTimeStr);
                    $inMins = (int)$inH * 60 + (int)$inM;

                    $lateMins = max(0, $inMins - $shiftStartMins);
                    $lateH = str_pad(floor($lateMins / 60), 2, '0', STR_PAD_LEFT);
                    $lateM = str_pad($lateMins % 60, 2, '0', STR_PAD_LEFT);
                    $lateStr = "$lateH:$lateM";

                    // Total Working Time (Total In-minutes)
                    $workMins = (int)$att->total_working_time;
                    $workH = str_pad(floor($workMins / 60), 2, '0', STR_PAD_LEFT);
                    $workM = str_pad($workMins % 60, 2, '0', STR_PAD_LEFT);
                    $workStr = "$workH:$workM";

                    // Match rules
                    foreach ($rules as $rule) {
                        $fromMins = $rule->from_hours * 60 + $rule->from_minutes;
                        $toMins = $rule->to_hours * 60 + $rule->to_minutes;
                        $rangeStr = str_pad($rule->from_hours, 2, '0', STR_PAD_LEFT) . ':' . str_pad($rule->from_minutes, 2, '0', STR_PAD_LEFT)
                                  . ' to ' . str_pad($rule->to_hours, 2, '0', STR_PAD_LEFT) . ':' . str_pad($rule->to_minutes, 2, '0', STR_PAD_LEFT);

                        $basis = strtolower(trim($rule->time_basis));

                        if ($basis === 'late coming' && $lateMins > 0) {
                            if ($lateMins >= $fromMins && $lateMins <= $toMins) {
                                $hits[] = [
                                    'date' => Carbon::parse($dateStr)->format('d-M-Y'),
                                    'shift' => "09:30 - 18:30\nMorning Shift",
                                    'actual' => $actualTiming,
                                    'rule_id' => $rule->id,
                                    'hit' => '-',
                                    'desc' => "Late Coming {$lateStr} [Range: {$rangeStr}]"
                                ];
                            }
                        }

                        if (in_array($basis, ['total time in', 'total in-minutes'])) {
                            if ($workMins >= $fromMins && $workMins <= $toMins) {
                                $hits[] = [
                                    'date' => Carbon::parse($dateStr)->format('d-M-Y'),
                                    'shift' => "09:30 - 18:30\nMorning Shift",
                                    'actual' => $actualTiming,
                                    'rule_id' => $rule->id,
                                    'hit' => '-',
                                    'desc' => "Total In-minutes {$workStr} [Range: {$rangeStr}]"
                                ];
                            }
                        }
                    }
                }
            }

            $reportData[] = [
                'employee' => $emp,
                'hits' => $hits
            ];
        }

        if ($isExportExcel) {
            return Excel::download(new TimeRulesRegisterExport($reportData), 'Time_Rules_Register_' . $monthText . '.xlsx');
        }

        return view('admin.report.time_rules_register.index', compact(
            'locations', 'costCenters', 'departments', 'employeesList',
            'monthDate', 'monthText', 'reportData', 'paginatedEmployees'
        ));
    }

    /**
     * Strike Register Report
     */
    public function strikeRegister(Request $request)
    {
        $locations = Location::orderBy('name')->get();
        $costCenters = CostCenter::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $employeesList = Employee::orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']);

        // Month parsing
        $monthInput = $request->input('month');
        if ($monthInput) {
            try {
                $monthDate = Carbon::parse($monthInput);
            } catch (\Exception $e) {
                $monthDate = Carbon::now();
            }
        } else {
            $hasSep = AttendanceDaily::whereBetween('attendance_date', ['2026-09-01', '2026-09-30'])->exists();
            $monthDate = $hasSep ? Carbon::parse('2026-09-01') : Carbon::now()->startOfMonth();
        }

        $fromDate = $monthDate->copy()->startOfMonth()->format('Y-m-d');
        $toDate = $monthDate->copy()->endOfMonth()->format('Y-m-d');
        $daysInMonth = $monthDate->daysInMonth;
        $monthText = strtoupper($monthDate->format('M-Y'));

        // Query employees
        $query = Employee::query()->with([
            'workProfiles.location',
            'workProfiles.department',
            'workProfiles.costCenter',
            'salaryRevisions' => function ($q) use ($toDate) {
                $q->where('effective_from', '<=', $toDate)->orderBy('effective_from', 'desc');
            }
        ]);

        $workProfileFilters = ['location_id', 'cost_center_id', 'department_id'];
        foreach ($workProfileFilters as $filter) {
            if ($request->filled($filter) && $request->$filter !== 'All' && $request->$filter !== '') {
                $query->whereHas('workProfiles', function($q) use ($filter, $request) {
                    $q->where($filter, $request->$filter);
                });
            }
        }

        if ($request->filled('employee_id') && $request->employee_id !== 'All' && $request->employee_id !== '') {
            $query->where('id', $request->employee_id);
        }

        $deductionFilter = $request->input('deduction');

        // Apply deduction filter on employee query
        if ($deductionFilter && $deductionFilter !== 'all' && $deductionFilter !== '') {
            $matchingStrikeQuery = EmployeeStrike::whereBetween('strike_date', [$fromDate, $toDate]);
            if ($deductionFilter === 'with_deductions') {
                $matchingStrikeQuery->whereHas('strikeRule', function($q) {
                    $q->where('deduction_type', '!=', 'None');
                });
            } elseif ($deductionFilter === 'no_deductions') {
                $matchingStrikeQuery->where(function($q) {
                    $q->whereNull('strike_rule_id')
                      ->orWhereHas('strikeRule', function($sq) {
                          $sq->where('deduction_type', 'None');
                      });
                });
            } else {
                $matchingStrikeQuery->whereHas('strikeRule', function($q) use ($deductionFilter) {
                    $q->where('deduction_type', $deductionFilter);
                });
            }

            $matchedEmpIds = $matchingStrikeQuery->pluck('employee_id')->filter()->unique()->toArray();
            $query->where(function($q) use ($matchedEmpIds) {
                $q->whereIn('id', $matchedEmpIds)->orWhereIn('user_id', $matchedEmpIds);
            });
        }

        // Prioritize employees who have strikes in the month so they appear at top
        $allMonthStrikeEmpIds = EmployeeStrike::whereBetween('strike_date', [$fromDate, $toDate])
            ->pluck('employee_id')
            ->filter()
            ->unique()
            ->toArray();

        if (!empty($allMonthStrikeEmpIds)) {
            $cleanIds = implode(',', array_map('intval', $allMonthStrikeEmpIds));
            $query->orderByRaw("CASE WHEN id IN ($cleanIds) OR user_id IN ($cleanIds) THEN 0 ELSE 1 END");
        }

        $query->orderBy('first_name');

        $isExportExcel = $request->input('action') === 'export_excel';
        $isExportPdf = $request->input('action') === 'export_pdf';

        if ($isExportExcel || $isExportPdf) {
            $employees = $query->get();
            $paginatedEmployees = null;
        } else {
            $paginatedEmployees = $query->paginate(20)->withQueryString();
            $employees = $paginatedEmployees->items();
        }

        $empIds = collect($employees)->pluck('id')->filter()->toArray();
        $userIds = collect($employees)->pluck('user_id')->filter()->toArray();
        $allIds = array_unique(array_merge($empIds, $userIds));

        // Fetch strikes for employees in month
        $strikes = EmployeeStrike::with('strikeRule')
            ->whereIn('employee_id', $allIds)
            ->whereBetween('strike_date', [$fromDate, $toDate])
            ->orderBy('strike_date')
            ->get();

        $strikesMap = [];
        foreach ($strikes as $strk) {
            $strikesMap[$strk->employee_id][] = $strk;
        }

        // Preload attendances for shift & punch timings
        $attendances = AttendanceDaily::with('details')
            ->whereIn('employee_id', $allIds)
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->get();

        $attendanceMap = [];
        foreach ($attendances as $att) {
            $rawDate = substr($att->getRawOriginal('attendance_date'), 0, 10);
            $attendanceMap[$att->employee_id . '_' . $rawDate] = $att;
        }

        $deductionFilter = $request->input('deduction');

        $reportData = [];

        foreach ($employees as $emp) {
            $baseSalary = (float)($emp->salary ?? 0);
            if ($baseSalary <= 0 && $emp->salaryRevisions && $emp->salaryRevisions->isNotEmpty()) {
                $rev = $emp->salaryRevisions->first();
                $baseSalary = (float)($rev->gross_salary ?: $rev->basic_salary ?: 0);
            }

            $rawStrikes = array_merge($strikesMap[$emp->id] ?? [], $strikesMap[$emp->user_id] ?? []);
            // Sort by strike date
            $rawStrikes = collect($rawStrikes)->unique('id')->sortBy(function($s) {
                return $s->getRawOriginal('strike_date') ?? $s->strike_date;
            })->values();

            $empStrikeRows = [];
            $strikeCount = 1;

            foreach ($rawStrikes as $strk) {
                $rule = $strk->strikeRule;
                $sDateStr = substr($strk->getRawOriginal('strike_date') ?? $strk->strike_date, 0, 10);
                $formattedDate = Carbon::parse($sDateStr)->format('d-M-Y');

                // Shift details
                $att = $attendanceMap[$emp->id . '_' . $sDateStr] ?? ($attendanceMap[$emp->user_id . '_' . $sDateStr] ?? null);
                $shiftText = "09:30 - 18:30\nMorning Shift";
                if ($att && $att->details && $att->details->first()) {
                    $det = $att->details->first();
                    $inT = $det->punch_in_time ? Carbon::parse($det->punch_in_time)->timezone('Asia/Kolkata')->format('H:i') : null;
                    $outT = $det->punch_out_time ? Carbon::parse($det->punch_out_time)->timezone('Asia/Kolkata')->format('H:i') : null;
                    if ($inT) {
                        $shiftText = "09:30 - 18:30\nMorning Shift (" . $inT . ($outT ? ' - ' . $outT : '') . ")";
                    }
                }

                $strikeName = $rule ? $rule->rule_type : ($strk->reason ?? 'Strike');
                $strikeColor = $rule ? $rule->strike_color : 'Yellow';
                $badgeClass = $rule ? $rule->color_badge : 'bg-warning text-dark';

                // Deductions
                $dedType = $rule ? ($rule->deduction_type ?: 'None') : 'None';
                $dedVal = $rule ? (float)$rule->deduction_value : 0.0;
                $dedAmount = 0.0;
                $dedTypeDisplay = $dedType;

                if ($dedType === 'Fixed') {
                    $dedAmount = $dedVal;
                    $dedTypeDisplay = 'Fixed (₹ ' . number_format($dedVal, 2) . ')';
                } elseif (in_array($dedType, ['Per Day', 'Full Day'])) {
                    $perDay = $baseSalary > 0 ? round($baseSalary / $daysInMonth, 2) : ($dedVal > 0 ? $dedVal : 0);
                    $dedAmount = $perDay;
                    $dedTypeDisplay = $dedType . ($perDay > 0 ? ' (₹ ' . number_format($perDay, 2) . ')' : '');
                } elseif ($dedType === 'Half Day') {
                    $halfDay = $baseSalary > 0 ? round(($baseSalary / $daysInMonth) / 2, 2) : ($dedVal > 0 ? $dedVal : 0);
                    $dedAmount = $halfDay;
                    $dedTypeDisplay = 'Half Day' . ($halfDay > 0 ? ' (₹ ' . number_format($halfDay, 2) . ')' : '');
                } elseif ($dedType === 'Per Hour') {
                    $perHour = $baseSalary > 0 ? round(($baseSalary / $daysInMonth) / 8, 2) : ($dedVal > 0 ? $dedVal : 0);
                    $dedAmount = $perHour;
                    $dedTypeDisplay = 'Per Hour' . ($perHour > 0 ? ' (₹ ' . number_format($perHour, 2) . ')' : '');
                } else {
                    $dedAmount = 0.0;
                    $dedTypeDisplay = '-';
                }

                // Check deduction filter
                if ($deductionFilter && $deductionFilter !== 'All' && $deductionFilter !== '') {
                    if ($deductionFilter === 'with_deductions' && $dedAmount <= 0) {
                        continue;
                    }
                    if ($deductionFilter === 'no_deductions' && $dedAmount > 0) {
                        continue;
                    }
                    if (!in_array($deductionFilter, ['with_deductions', 'no_deductions']) && strtolower($dedType) !== strtolower($deductionFilter)) {
                        continue;
                    }
                }

                $empStrikeRows[] = [
                    'id' => $strk->id,
                    'date' => $formattedDate,
                    'shift' => $shiftText,
                    'strike_name' => $strikeName,
                    'strike_color' => $strikeColor,
                    'badge_class' => $badgeClass,
                    'strike_count' => $strikeCount++,
                    'base_amount' => $baseSalary > 0 ? '₹ ' . number_format($baseSalary, 2) : '-',
                    'deduction_type' => $dedTypeDisplay,
                    'deduction_amount' => $dedAmount > 0 ? '₹ ' . number_format($dedAmount, 2) : '0.00',
                    'status' => $strk->status ?? 'Active',
                    'reason' => $strk->reason ?? '',
                ];
            }

            if ($deductionFilter === 'with_deductions' && empty($empStrikeRows)) {
                continue;
            }

            $reportData[] = [
                'employee' => $emp,
                'strikes' => $empStrikeRows
            ];
        }

        if ($isExportExcel) {
            return Excel::download(new StrikeRegisterExport($reportData), 'Strike_Register_' . $monthText . '.xlsx');
        }

        return view('admin.report.strike_register.index', compact(
            'locations', 'costCenters', 'departments', 'employeesList',
            'monthDate', 'monthText', 'reportData', 'paginatedEmployees'
        ));
    }

    /**
     * Travel Register Report
     */
    public function travelRegister(Request $request)
    {
        $businessUnits = BusinessUnit::orderBy('unit_name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $salaryComponents = SalaryComponent::where('active', 1)->orderBy('name')->get();

        // Date range
        $fromDateInput = $request->input('from_date');
        $toDateInput = $request->input('to_date');

        if ($fromDateInput) {
            try {
                $fromDate = Carbon::parse($fromDateInput)->format('Y-m-d');
            } catch (\Exception $e) {
                $fromDate = Carbon::now()->format('Y-m-d');
            }
        } else {
            $fromDate = Carbon::now()->format('Y-m-d');
        }

        if ($toDateInput) {
            try {
                $toDate = Carbon::parse($toDateInput)->format('Y-m-d');
            } catch (\Exception $e) {
                $toDate = Carbon::now()->format('Y-m-d');
            }
        } else {
            $toDate = Carbon::now()->format('Y-m-d');
        }

        $hideEmptyRecords = $request->has('hide_empty_records') ? $request->boolean('hide_empty_records') : true;
        $hideImages = $request->boolean('hide_images');
        $distanceSelection = $request->input('distance_selection', 'Visits');
        $salaryComponentId = $request->input('salary_component_id');

        // Query employees
        $query = Employee::query()->with([
            'workProfiles.businessUnit',
            'workProfiles.location',
            'workProfiles.department',
        ]);

        if ($request->filled('business_unit_id') && $request->business_unit_id !== 'All' && $request->business_unit_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }

        if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('employee_name')) {
            $term = trim($request->employee_name);
            $query->where(function($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%");
            });
        }

        // Check active visit employees in date range
        $activeVisitEmpIds = AttendanceDailyDetail::where(function($q) use ($fromDate, $toDate) {
            $q->whereBetween('punch_in_time', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
              ->orWhereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        })
        ->where(function($q) {
            $q->whereNotNull('punch_in_location')
              ->orWhereNotNull('punch_in_latitude')
              ->orWhere('punch_in_type', 'remote');
        })
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->toArray();

        if ($hideEmptyRecords) {
            if (empty($activeVisitEmpIds)) {
                $query->whereRaw('1 = 0'); // No records found
            } else {
                $query->where(function($q) use ($activeVisitEmpIds) {
                    $q->whereIn('id', $activeVisitEmpIds)->orWhereIn('user_id', $activeVisitEmpIds);
                });
            }
        } elseif (!empty($activeVisitEmpIds)) {
            $cleanIds = implode(',', array_map('intval', $activeVisitEmpIds));
            $query->orderByRaw("CASE WHEN id IN ($cleanIds) OR user_id IN ($cleanIds) THEN 0 ELSE 1 END");
        }

        $query->orderBy('first_name');

        $isExportExcel = $request->input('action') === 'export_excel';
        $isExportPdf = $request->input('action') === 'export_pdf';

        if ($isExportExcel || $isExportPdf) {
            $employees = $query->get();
            $paginatedEmployees = null;
        } else {
            $paginatedEmployees = $query->paginate(20)->withQueryString();
            $employees = $paginatedEmployees->items();
        }

        $empIds = collect($employees)->pluck('id')->filter()->toArray();
        $userIds = collect($employees)->pluck('user_id')->filter()->toArray();
        $allIds = array_unique(array_merge($empIds, $userIds));

        // Fetch details
        $details = [];
        if (!empty($allIds)) {
            $details = AttendanceDailyDetail::whereIn('employee_id', $allIds)
                ->where(function($q) use ($fromDate, $toDate) {
                    $q->whereBetween('punch_in_time', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
                      ->orWhereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
                })
                ->get();
        }

        $detailsMap = [];
        foreach ($details as $d) {
            $detailsMap[$d->employee_id][] = $d;
        }

        $reportData = [];

        foreach ($employees as $emp) {
            $empDetails = array_merge($detailsMap[$emp->id] ?? [], $detailsMap[$emp->user_id] ?? []);

            $visitsCount = 0;
            $travelDistanceKm = 0.0;
            $submittedKm = 0.0;
            $approvedKm = 0.0;

            foreach ($empDetails as $det) {
                if ($det->punch_in_location || $det->punch_in_latitude || $det->punch_in_type === 'remote') {
                    $visitsCount++;
                }
                if ($det->punch_in_latitude && $det->punch_out_latitude) {
                    $dist = $this->calculateHaversineDistance(
                        (float)$det->punch_in_latitude, (float)$det->punch_in_longitude,
                        (float)$det->punch_out_latitude, (float)$det->punch_out_longitude
                    );
                    $travelDistanceKm += $dist;
                }
            }

            $submittedKm = $travelDistanceKm;
            $approvedKm = $travelDistanceKm;
            $ratePerKm = 5.0; // Standard rate ₹5/km
            $amount = round($approvedKm * $ratePerKm, 2);

            $hasRecords = ($visitsCount > 0 || $travelDistanceKm > 0);

            if ($hideEmptyRecords && !$hasRecords) {
                continue;
            }

            $reportData[] = [
                'employee' => $emp,
                'visits' => $visitsCount,
                'travels' => number_format($travelDistanceKm, 2) . ' km',
                'submitted' => number_format($submittedKm, 2) . ' km',
                'approved' => number_format($approvedKm, 2) . ' km',
                'amount' => '₹ ' . number_format($amount, 2),
                'details' => $empDetails,
            ];
        }

        if ($isExportExcel) {
            return Excel::download(new TravelRegisterExport($reportData), 'Travel_Register_' . $fromDate . '_to_' . $toDate . '.xlsx');
        }

        return view('admin.report.travel_register.index', compact(
            'businessUnits', 'locations', 'departments', 'salaryComponents',
            'fromDate', 'toDate', 'reportData', 'paginatedEmployees',
            'hideEmptyRecords', 'hideImages', 'distanceSelection', 'salaryComponentId'
        ));
    }

    private function calculateHaversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

    /**
     * Daily Attendance Report
     */
    public function dailyAttendance(Request $request)
    {
        $businessUnits = BusinessUnit::orderBy('unit_name')->get();
        $locations = Location::orderBy('name')->get();
        $costCenters = CostCenter::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        // Dates
        $fromDateInput = $request->input('from_date');
        $toDateInput = $request->input('to_date');

        if ($fromDateInput) {
            try {
                $fromDate = Carbon::parse($fromDateInput)->format('Y-m-d');
            } catch (\Exception $e) {
                $fromDate = Carbon::now()->format('Y-m-d');
            }
        } else {
            $latestAtt = AttendanceDaily::orderBy('attendance_date', 'desc')->first();
            $fromDate = $latestAtt ? $latestAtt->attendance_date->format('Y-m-d') : Carbon::now()->format('Y-m-d');
        }

        if ($toDateInput) {
            try {
                $toDate = Carbon::parse($toDateInput)->format('Y-m-d');
            } catch (\Exception $e) {
                $toDate = $fromDate;
            }
        } else {
            $toDate = $fromDate;
        }

        // Query employees
        $query = Employee::query()->with([
            'workProfiles.businessUnit',
            'workProfiles.location',
            'workProfiles.costCenter',
            'workProfiles.department',
        ]);

        if ($request->filled('business_unit_id') && $request->business_unit_id !== 'All' && $request->business_unit_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }

        if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'All' && $request->cost_center_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('employee')) {
            $term = trim($request->employee);
            $query->where(function($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%");
            });
        }

        // Prioritize employees who have attendances in date range
        $activeAttEmpIds = AttendanceDaily::whereBetween('attendance_date', [$fromDate, $toDate])
            ->pluck('employee_id')
            ->filter()
            ->unique()
            ->toArray();

        if (!empty($activeAttEmpIds)) {
            $cleanIds = implode(',', array_map('intval', $activeAttEmpIds));
            $query->orderByRaw("CASE WHEN id IN ($cleanIds) OR user_id IN ($cleanIds) THEN 0 ELSE 1 END");
        }

        $query->orderBy('first_name');

        $isDownload = $request->input('action') === 'download' || $request->has('download');

        if ($isDownload) {
            $employees = $query->get();
            $paginatedEmployees = null;
        } else {
            $paginatedEmployees = $query->paginate(25)->withQueryString();
            $employees = $paginatedEmployees->items();
        }

        $empIds = collect($employees)->pluck('id')->filter()->toArray();
        $userIds = collect($employees)->pluck('user_id')->filter()->toArray();
        $allIds = array_unique(array_merge($empIds, $userIds));

        // Fetch attendances with details
        $attendances = AttendanceDaily::with('details')
            ->whereIn('employee_id', $allIds)
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->get();

        $attendanceMap = [];
        foreach ($attendances as $att) {
            $rawDate = substr($att->getRawOriginal('attendance_date') ?? $att->attendance_date, 0, 10);
            $attendanceMap[$att->employee_id . '_' . $rawDate] = $att;
        }

        $period = CarbonPeriod::create($fromDate, $toDate);
        $dates = [];
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        $reportData = [];

        foreach ($employees as $emp) {
            foreach ($dates as $date) {
                $att = $attendanceMap[$emp->id . '_' . $date] ?? ($attendanceMap[$emp->user_id . '_' . $date] ?? null);

                $status = 'Absent';
                $statusClass = 'badge-absent';
                $firstInTime = '-';
                $firstInType = null;
                $firstInLocation = '';
                $lastOutTime = '-';
                $lastOutType = null;
                $lastOutLocation = '';
                $totalWorkTime = '00:00';
                $lateBy = '-';
                $punchLogs = [];

                if ($att) {
                    $rawStatus = strtolower(trim($att->status ?? 'absent'));
                    if (in_array($rawStatus, ['present', 'punched_in', 'punched_out', 'present (late)'])) {
                        $status = 'Present';
                        $statusClass = 'badge-present';
                    } elseif (in_array($rawStatus, ['half_day', 'half day', 'hd'])) {
                        $status = 'Half Day';
                        $statusClass = 'badge-half-day';
                    } elseif (in_array($rawStatus, ['week off', 'week_off', 'wo'])) {
                        $status = 'Week Off';
                        $statusClass = 'badge-week-off';
                    } elseif (in_array($rawStatus, ['holiday', 'h'])) {
                        $status = 'Holiday';
                        $statusClass = 'badge-holiday';
                    } elseif (in_array($rawStatus, ['leave', 'l', 'paid_leave'])) {
                        $status = 'Leave';
                        $statusClass = 'badge-leave';
                    }

                    if ($att->is_late || $att->late_minutes > 0) {
                        $lateMins = (int)$att->late_minutes;
                        $lateH = floor($lateMins / 60);
                        $lateM = $lateMins % 60;
                        $lateBy = ($lateH > 0 ? "{$lateH}h " : '') . "{$lateM}m";
                    }

                    $workMins = (int)($att->total_working_time ?: $att->working_time_for_day ?: 0);
                    if ($workMins > 0) {
                        $totalWorkTime = sprintf('%02d:%02d hrs', floor($workMins / 60), $workMins % 60);
                    }

                    if ($att->details && $att->details->count() > 0) {
                        $sortedDetails = $att->details->sortBy('punch_in_time');

                        $firstIn = $sortedDetails->first();
                        if ($firstIn && $firstIn->punch_in_time) {
                            $firstInTime = Carbon::parse($firstIn->punch_in_time)->timezone('Asia/Kolkata')->format('H:i');
                            $firstInType = $this->resolvePunchSource($firstIn->punch_in_type, $firstIn->device_name);
                            $firstInLocation = $firstIn->punch_in_location ?? '';
                        }

                        $lastOut = $sortedDetails->whereNotNull('punch_out_time')->last() ?? $sortedDetails->last();
                        if ($lastOut && $lastOut->punch_out_time) {
                            $lastOutTime = Carbon::parse($lastOut->punch_out_time)->timezone('Asia/Kolkata')->format('H:i');
                            $lastOutType = $this->resolvePunchSource($lastOut->punch_out_type ?? $lastOut->punch_in_type, $lastOut->device_name);
                            $lastOutLocation = $lastOut->punch_out_location ?? '';
                        }

                        foreach ($sortedDetails as $d) {
                            $inT = $d->punch_in_time ? Carbon::parse($d->punch_in_time)->timezone('Asia/Kolkata')->format('H:i') : null;
                            $outT = $d->punch_out_time ? Carbon::parse($d->punch_out_time)->timezone('Asia/Kolkata')->format('H:i') : null;

                            $punchLogs[] = [
                                'in_time' => $inT,
                                'in_type' => $inT ? $this->resolvePunchSource($d->punch_in_type, $d->device_name) : null,
                                'in_location' => $d->punch_in_location,
                                'out_time' => $outT,
                                'out_type' => $outT ? $this->resolvePunchSource($d->punch_out_type ?? $d->punch_in_type, $d->device_name) : null,
                                'out_location' => $d->punch_out_location,
                            ];
                        }
                    }
                }

                $formattedDate = Carbon::parse($date)->format('d-M-Y');
                $dayName = Carbon::parse($date)->format('D');

                $reportData[] = [
                    'employee' => $emp,
                    'date' => "{$formattedDate} ({$dayName})",
                    'raw_date' => $date,
                    'shift' => '09:30 - 18:30 (Morning Shift)',
                    'status' => $status,
                    'status_class' => $statusClass,
                    'first_in_time' => $firstInTime,
                    'first_in_type' => $firstInType,
                    'first_in_location' => $firstInLocation,
                    'last_out_time' => $lastOutTime,
                    'last_out_type' => $lastOutType,
                    'last_out_location' => $lastOutLocation,
                    'total_work_time' => $totalWorkTime,
                    'late_by' => $lateBy,
                    'punch_logs' => $punchLogs,
                    'punches_log' => count($punchLogs) > 0 ? implode('; ', array_map(function($p) {
                        return ($p['in_time'] ? 'IN: ' . $p['in_time'] . ' [' . ($p['in_type']['name'] ?? '') . ']' : '') .
                               ($p['out_time'] ? ' OUT: ' . $p['out_time'] . ' [' . ($p['out_type']['name'] ?? '') . ']' : '');
                    }, $punchLogs)) : '-',
                ];
            }
        }

        if ($isDownload) {
            return Excel::download(new DailyAttendanceExport($reportData), 'Daily_Attendance_' . $fromDate . '_to_' . $toDate . '.xlsx');
        }

        return view('admin.report.daily_attendance.index', compact(
            'businessUnits', 'locations', 'costCenters', 'departments',
            'fromDate', 'toDate', 'reportData', 'paginatedEmployees'
        ));
    }

    private function resolvePunchSource($type, $device = null)
    {
        $type = strtolower(trim((string)$type));

        if (in_array($type, ['remote', 'gps', 'geo'])) {
            return ['name' => 'Remote', 'icon' => 'ri-map-pin-user-line', 'class' => 'badge-remote'];
        }
        if (in_array($type, ['selfie', 'face'])) {
            return ['name' => 'Selfie', 'icon' => 'ri-camera-lens-line', 'class' => 'badge-selfie'];
        }
        if (in_array($type, ['web', 'chat', 'portal'])) {
            return ['name' => 'Web/Chat', 'icon' => 'ri-global-line', 'class' => 'badge-web-chat'];
        }
        if (in_array($type, ['qr', 'qr_scan'])) {
            return ['name' => 'QR Scan', 'icon' => 'ri-qr-code-line', 'class' => 'badge-qr-scan'];
        }
        if (in_array($type, ['lens', 'runtime_lens'])) {
            return ['name' => 'Runtime Lens', 'icon' => 'ri-focus-3-line', 'class' => 'badge-lens'];
        }
        if (in_array($type, ['biometric', 'biometric_fetch', 'device', 'fingerprint'])) {
            return ['name' => 'Biometric Fetch', 'icon' => 'ri-fingerprint-line', 'class' => 'badge-bio-fetch'];
        }
        if (in_array($type, ['biometric_sync', 'sync'])) {
            return ['name' => 'Biometric Sync', 'icon' => 'ri-refresh-line', 'class' => 'badge-bio-sync'];
        }
        if (in_array($type, ['manual', 'admin', 'update'])) {
            return ['name' => 'Manual', 'icon' => 'ri-edit-line', 'class' => 'badge-manual'];
        }
        if (in_array($type, ['excel', 'import', 'excel_import'])) {
            return ['name' => 'Excel Import', 'icon' => 'ri-file-excel-line', 'class' => 'badge-excel-import'];
        }
        if (in_array($type, ['missed'])) {
            return ['name' => 'Missed', 'icon' => 'ri-error-warning-line', 'class' => 'badge-missed'];
        }
        if (in_array($type, ['relax', 'time_relax', 'relaxation'])) {
            return ['name' => 'Time Relax.', 'icon' => 'ri-time-line', 'class' => 'badge-time-relax'];
        }
        if (in_array($type, ['travel'])) {
            return ['name' => 'Travel', 'icon' => 'ri-car-line', 'class' => 'badge-travel'];
        }
        if (in_array($type, ['api'])) {
            return ['name' => 'API', 'icon' => 'ri-code-s-slash-line', 'class' => 'badge-api'];
        }

        return ['name' => 'Web/Chat', 'icon' => 'ri-global-line', 'class' => 'badge-web-chat'];
    }

    /**
     * Punch Details Report
     */
    public function punchDetails(Request $request)
    {
        $locations = Location::orderBy('name')->get();
        $costCenters = CostCenter::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        // Dates
        $fromDateInput = $request->input('from_date');
        $toDateInput = $request->input('to_date');

        if ($fromDateInput) {
            try {
                $fromDate = Carbon::parse($fromDateInput)->format('Y-m-d');
            } catch (\Exception $e) {
                $fromDate = Carbon::now()->format('Y-m-d');
            }
        } else {
            $latestPunch = AttendanceDailyDetail::orderBy('punch_in_time', 'desc')->first();
            $fromDate = $latestPunch && $latestPunch->punch_in_time ? Carbon::parse($latestPunch->punch_in_time)->format('Y-m-d') : Carbon::now()->format('Y-m-d');
        }

        if ($toDateInput) {
            try {
                $toDate = Carbon::parse($toDateInput)->format('Y-m-d');
            } catch (\Exception $e) {
                $toDate = $fromDate;
            }
        } else {
            $toDate = Carbon::now()->format('Y-m-d');
        }

        $hideEmptyRecords = $request->has('hide_empty_records') ? $request->boolean('hide_empty_records') : false;

        // Query employees
        $query = Employee::query()->with([
            'workProfiles.location',
            'workProfiles.costCenter',
            'workProfiles.department',
        ]);

        if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'All' && $request->cost_center_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }

        if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== '') {
            $query->whereHas('workProfiles', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('employee')) {
            $term = trim($request->employee);
            $query->where(function($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('employee_code', 'like', "%{$term}%");
            });
        }

        // Find employees with punches in date range
        $punchEmpIds = AttendanceDailyDetail::where(function($q) use ($fromDate, $toDate) {
            $q->whereBetween('punch_in_time', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
              ->orWhereBetween('punch_out_time', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
              ->orWhereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        })
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->toArray();

        if ($hideEmptyRecords) {
            if (empty($punchEmpIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where(function($q) use ($punchEmpIds) {
                    $q->whereIn('id', $punchEmpIds)->orWhereIn('user_id', $punchEmpIds);
                });
            }
        } elseif (!empty($punchEmpIds)) {
            $cleanIds = implode(',', array_map('intval', $punchEmpIds));
            $query->orderByRaw("CASE WHEN id IN ($cleanIds) OR user_id IN ($cleanIds) THEN 0 ELSE 1 END");
        }

        $query->orderBy('first_name');

        $isDownload = $request->input('action') === 'download' || $request->has('download');

        if ($isDownload) {
            $employees = $query->get();
            $paginatedEmployees = null;
        } else {
            $paginatedEmployees = $query->paginate(25)->withQueryString();
            $employees = $paginatedEmployees->items();
        }

        $empIds = collect($employees)->pluck('id')->filter()->toArray();
        $userIds = collect($employees)->pluck('user_id')->filter()->toArray();
        $allIds = array_unique(array_merge($empIds, $userIds));

        // Fetch punch details
        $details = [];
        if (!empty($allIds)) {
            $details = AttendanceDailyDetail::whereIn('employee_id', $allIds)
                ->where(function($q) use ($fromDate, $toDate) {
                    $q->whereBetween('punch_in_time', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
                      ->orWhereBetween('punch_out_time', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
                      ->orWhereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
                })
                ->orderBy('punch_in_time', 'desc')
                ->get();
        }

        $detailsMap = [];
        foreach ($details as $d) {
            $detailsMap[$d->employee_id][] = $d;
        }

        $reportData = [];

        foreach ($employees as $emp) {
            $empDetails = array_merge($detailsMap[$emp->id] ?? [], $detailsMap[$emp->user_id] ?? []);

            if (empty($empDetails)) {
                if (!$hideEmptyRecords) {
                    $reportData[] = [
                        'employee' => $emp,
                        'has_punch' => false,
                        'direction' => '-',
                        'source' => '-',
                        'source_info' => null,
                        'datetime' => '-',
                        'raw_datetime' => null,
                        'location' => 'No punches recorded',
                        'latitude' => null,
                        'longitude' => null,
                        'device_ip' => '-',
                    ];
                }
            } else {
                foreach ($empDetails as $det) {
                    if ($det->punch_in_time) {
                        $inDt = Carbon::parse($det->punch_in_time)->timezone('Asia/Kolkata');
                        $src = $this->resolvePunchSource($det->punch_in_type, $det->device_name);
                        $reportData[] = [
                            'employee' => $emp,
                            'has_punch' => true,
                            'direction' => 'IN',
                            'source' => $src['name'],
                            'source_info' => $src,
                            'datetime' => $inDt->format('d-M-Y H:i:s'),
                            'raw_datetime' => $inDt->timestamp,
                            'location' => $det->punch_in_location ?: ($det->punch_in_latitude ? "{$det->punch_in_latitude}, {$det->punch_in_longitude}" : 'Location unavailable'),
                            'latitude' => $det->punch_in_latitude,
                            'longitude' => $det->punch_in_longitude,
                            'device_ip' => trim(($det->device_name ?? '') . ' ' . ($det->ip_address ?? '')),
                        ];
                    }

                    if ($det->punch_out_time) {
                        $outDt = Carbon::parse($det->punch_out_time)->timezone('Asia/Kolkata');
                        $src = $this->resolvePunchSource($det->punch_out_type ?? $det->punch_in_type, $det->device_name);
                        $reportData[] = [
                            'employee' => $emp,
                            'has_punch' => true,
                            'direction' => 'OUT',
                            'source' => $src['name'],
                            'source_info' => $src,
                            'datetime' => $outDt->format('d-M-Y H:i:s'),
                            'raw_datetime' => $outDt->timestamp,
                            'location' => $det->punch_out_location ?: ($det->punch_out_latitude ? "{$det->punch_out_latitude}, {$det->punch_out_longitude}" : 'Location unavailable'),
                            'latitude' => $det->punch_out_latitude,
                            'longitude' => $det->punch_out_longitude,
                            'device_ip' => trim(($det->device_name ?? '') . ' ' . ($det->ip_address ?? '')),
                        ];
                    }
                }
            }
        }

        if ($isDownload) {
            return Excel::download(new PunchDetailsExport($reportData), 'Punch_Details_' . $fromDate . '_to_' . $toDate . '.xlsx');
        }

        return view('admin.report.punch_details.index', compact(
            'locations', 'costCenters', 'departments',
            'fromDate', 'toDate', 'reportData', 'paginatedEmployees', 'hideEmptyRecords'
        ));
    }

    public function manualUpdates(Request $request)
    {
        $businessId = auth()->user()->business_id ?? 7;

        $locations = Location::where('business_id', $businessId)->orWhereNull('business_id')->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orWhereNull('business_id')->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orWhereNull('business_id')->orderBy('name')->get();

        // Month handling
        $rawMonth = $request->input('month');
        try {
            if ($rawMonth) {
                $selectedDate = Carbon::parse($rawMonth);
            } else {
                $selectedDate = Carbon::now();
            }
        } catch (\Exception $e) {
            $selectedDate = Carbon::now();
        }

        $monthKey = $selectedDate->format('Y-m'); // e.g. '2026-10'
        $monthDisplay = strtoupper($selectedDate->format('M-Y')); // e.g. 'OCT-2026'
        $prevMonth = $selectedDate->copy()->subMonth()->format('Y-m');
        $nextMonth = $selectedDate->copy()->addMonth()->format('Y-m');

        // Base employee query with filters
        $empQuery = Employee::with(['workProfiles.department', 'workProfiles.location', 'workProfiles.costCenter', 'user'])
            ->where('business_id', $businessId);

        if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== '') {
            $empQuery->whereHas('workProfiles', function($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }
        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'All' && $request->cost_center_id !== '') {
            $empQuery->whereHas('workProfiles', function($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }
        if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== '') {
            $empQuery->whereHas('workProfiles', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            $empQuery->where(function($q) use ($searchTerm) {
                $q->where('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%")
                  ->orWhere('employee_code', 'like', "%{$searchTerm}%");
            });
        }

        $filteredEmployees = $empQuery->get();
        $allowedUserIds = $filteredEmployees->pluck('user_id')->filter()->unique()->toArray();
        $allowedEmpIds = $filteredEmployees->pluck('id')->filter()->unique()->toArray();

        // 1. Fetch ManualAttendance records
        $manualAttendances = ManualAttendance::where('business_id', $businessId)
            ->where('month_year', $monthKey)
            ->where(function($q) use ($allowedUserIds, $allowedEmpIds) {
                $q->whereIn('employee_id', $allowedUserIds)
                  ->orWhereIn('employee_id', $allowedEmpIds);
            })
            ->with(['histories.user'])
            ->get();

        $reportData = [];

        foreach ($manualAttendances as $ma) {
            $emp = $filteredEmployees->first(function($e) use ($ma) {
                return $e->user_id == $ma->employee_id || $e->id == $ma->employee_id;
            });
            if (!$emp) continue;

            if ($ma->histories->count() > 0) {
                foreach ($ma->histories as $h) {
                    $changesSummary = [];
                    $changesDetails = [];
                    $remark = '-';

                    if (is_array($h->changes)) {
                        foreach ($h->changes as $key => $val) {
                            if ($key === 'remark') {
                                $remark = is_string($val) ? $val : json_encode($val);
                                continue;
                            }
                            $label = ucwords(str_replace('_', ' ', $key));
                            if (is_array($val) && (isset($val['old']) || isset($val['new']))) {
                                $oldVal = is_array($val['old'] ?? null) ? json_encode($val['old']) : ($val['old'] ?? '-');
                                $newVal = is_array($val['new'] ?? null) ? json_encode($val['new']) : ($val['new'] ?? '-');
                                $changesSummary[] = "{$label}: {$oldVal} -> {$newVal}";
                                $changesDetails[] = [
                                    'field' => $label,
                                    'old' => $oldVal,
                                    'new' => $newVal,
                                ];
                            } else {
                                $strVal = is_array($val) ? json_encode($val) : $val;
                                $changesSummary[] = "{$label}: {$strVal}";
                                $changesDetails[] = [
                                    'field' => $label,
                                    'old' => '-',
                                    'new' => $strVal,
                                ];
                            }
                        }
                    }

                    $actionType = $h->action === 'created' ? 'Monthly Attendance Created' : 'Monthly Attendance Adjusted';
                    $updatedAt = $h->created_at ? $h->created_at->format('d-M-Y h:i A') : '-';
                    $rawTime = $h->created_at ? $h->created_at->timestamp : 0;
                    $updatedBy = $h->user ? $h->user->name : 'System Admin';

                    $reportData[] = [
                        'employee' => $emp,
                        'period' => Carbon::parse($monthKey . '-01')->format('M-Y'),
                        'updated_at' => $updatedAt,
                        'raw_time' => $rawTime,
                        'updated_by' => $updatedBy,
                        'changes_summary' => !empty($changesSummary) ? implode(', ', $changesSummary) : 'Attendance record modified',
                        'changes_details' => $changesDetails,
                        'action_type' => $actionType,
                        'remark' => $remark,
                    ];
                }
            } else {
                $updatedAt = $ma->updated_at ? $ma->updated_at->format('d-M-Y h:i A') : ($ma->created_at ? $ma->created_at->format('d-M-Y h:i A') : '-');
                $rawTime = $ma->updated_at ? $ma->updated_at->timestamp : 0;
                $summary = "Present: {$ma->present_days}, Absent: {$ma->absent_days}, Holidays: {$ma->holiday_days}, Week-off: {$ma->week_off_days}";
                $reportData[] = [
                    'employee' => $emp,
                    'period' => Carbon::parse($monthKey . '-01')->format('M-Y'),
                    'updated_at' => $updatedAt,
                    'raw_time' => $rawTime,
                    'updated_by' => 'System Admin',
                    'changes_summary' => $summary,
                    'changes_details' => [
                        ['field' => 'Present Days', 'old' => '-', 'new' => $ma->present_days],
                        ['field' => 'Absent Days', 'old' => '-', 'new' => $ma->absent_days],
                    ],
                    'action_type' => 'Manual Attendance Entry',
                    'remark' => 'Manual monthly attendance recorded',
                ];
            }
        }

        // 2. Fetch manual punch updates in AttendanceDailyDetail
        $startDate = $selectedDate->copy()->startOfMonth()->format('Y-m-d');
        $endDate = $selectedDate->copy()->endOfMonth()->format('Y-m-d');

        $manualPunches = AttendanceDailyDetail::where('business_id', $businessId)
            ->where(function($q) {
                $q->where('punch_in_type', 'manual')
                  ->orWhere('punch_out_type', 'manual');
            })
            ->whereHas('attendanceDaily', function($q) use ($startDate, $endDate) {
                $q->whereBetween('attendance_date', [$startDate, $endDate]);
            })
            ->where(function($q) use ($allowedUserIds, $allowedEmpIds) {
                $q->whereIn('employee_id', $allowedUserIds)
                  ->orWhereIn('employee_id', $allowedEmpIds);
            })
            ->with(['attendanceDaily'])
            ->get();

        foreach ($manualPunches as $mp) {
            $emp = $filteredEmployees->first(function($e) use ($mp) {
                return $e->user_id == $mp->employee_id || $e->id == $mp->employee_id;
            });
            if (!$emp) continue;

            $attDate = $mp->attendanceDaily ? Carbon::parse($mp->attendanceDaily->attendance_date)->format('d-M-Y') : Carbon::parse($mp->punch_in_time)->format('d-M-Y');
            $inTime = $mp->punch_in_time ? Carbon::parse($mp->punch_in_time)->format('h:i A') : '-';
            $outTime = $mp->punch_out_time ? Carbon::parse($mp->punch_out_time)->format('h:i A') : '-';
            
            $changesSummary = "Punch In: {$inTime} (Manual), Punch Out: {$outTime} (Manual)";
            $changesDetails = [
                ['field' => 'Punch In', 'old' => 'None', 'new' => "{$inTime} (Manual)"],
                ['field' => 'Punch Out', 'old' => 'None', 'new' => "{$outTime} (Manual)"],
            ];

            $reportData[] = [
                'employee' => $emp,
                'period' => $attDate,
                'updated_at' => $mp->updated_at ? $mp->updated_at->format('d-M-Y h:i A') : ($mp->created_at ? $mp->created_at->format('d-M-Y h:i A') : '-'),
                'raw_time' => $mp->updated_at ? $mp->updated_at->timestamp : 0,
                'updated_by' => 'HR Admin',
                'changes_summary' => $changesSummary,
                'changes_details' => $changesDetails,
                'action_type' => 'Manual Punch Regularization',
                'remark' => $mp->punch_in_location ?: ($mp->attendanceDaily->remark ?? 'Manual punch entry'),
            ];
        }

        // Sort by raw_time descending (latest updates first)
        usort($reportData, function($a, $b) {
            return ($b['raw_time'] ?? 0) <=> ($a['raw_time'] ?? 0);
        });

        // Handle Excel Download
        if ($request->input('action') === 'export_excel' || $request->has('export_excel')) {
            return Excel::download(new ManualUpdatesExport($reportData), 'Manual_Updates_' . $monthKey . '.xlsx');
        }

        // Paginate records for clean UI
        $page = (int) $request->input('page', 1);
        $perPage = 25;
        $offset = ($page - 1) * $perPage;
        $paginatedRecords = new \Illuminate\Pagination\LengthAwarePaginator(
            array_slice($reportData, $offset, $perPage),
            count($reportData),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.report.manual_updates.index', compact(
            'locations', 'costCenters', 'departments',
            'monthKey', 'monthDisplay', 'prevMonth', 'nextMonth',
            'reportData', 'paginatedRecords'
        ));
    }
}





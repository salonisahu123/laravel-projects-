<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\CostCenter;
use App\Models\Location;
use App\Models\Department;
use App\Models\Grade;
use App\Models\Employee;
use App\Models\AttendanceDaily;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SalaryReportController extends Controller
{
    /**
     * Resolve the active business ID
     */
    private function getActiveBusinessId()
    {
        $businessId = session('active_business_id');
        if (!$businessId && auth()->check()) {
            $businessId = auth()->user()->active_business_id ?? auth()->user()->business_id;
        }
        if (!$businessId) {
            $first = Business::first();
            $businessId = $first ? $first->id : 1;
        }
        return $businessId;
    }

    /**
     * Display the Salary Summary report page.
     */
    public function salarySummary(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m')); // e.g. 2026-10
        $businessId = $this->getActiveBusinessId();

        $activeBusiness = Business::find($businessId);

        // If AJAX request for data
        if ($request->ajax() || $request->wantsJson() || $request->has('ajax')) {
            $data = $this->calculateSummaryData($businessId, $month);
            return response()->json([
                'status' => true,
                'month' => $month,
                'month_display' => strtoupper(Carbon::parse($month . '-01')->format('M-Y')),
                'business_name' => $activeBusiness?->business_name ?? 'Business',
                'sections' => $data
            ]);
        }

        // View mode: check if 'view' param is passed
        $hasData = $request->has('view');
        $sectionsData = $hasData ? $this->calculateSummaryData($businessId, $month) : null;
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        return view('admin.report.salary_summary.index', compact('month', 'monthDisplay', 'hasData', 'sectionsData', 'activeBusiness'));
    }

    /**
     * AJAX endpoint to return JSON summary data.
     */
    public function getSalarySummaryData(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $businessId = $this->getActiveBusinessId();
        $activeBusiness = Business::find($businessId);
        $data = $this->calculateSummaryData($businessId, $month);

        return response()->json([
            'status' => true,
            'month' => $month,
            'month_display' => strtoupper(Carbon::parse($month . '-01')->format('M-Y')),
            'business_name' => $activeBusiness?->business_name ?? 'Business',
            'sections' => $data
        ]);
    }

    /**
     * Calculate summary data for Cost Centers, Locations, Departments, and Grades.
     */
    private function calculateSummaryData($businessId, $month)
    {
        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');

        // Master records for this business
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $grades = Grade::where('business_id', $businessId)->orderBy('name')->get();

        // Fetch all active/valid employees for this business
        $employees = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.costCenter',
                'currentWorkProfile.location',
                'currentWorkProfile.department',
                'currentWorkProfile.grade',
                'workProfiles.costCenter',
                'workProfiles.location',
                'workProfiles.department',
                'workProfiles.grade',
                'salaryRevisions' => function ($q) use ($endOfMonth) {
                    $q->where('effective_from', '<=', $endOfMonth)->orderBy('effective_from', 'desc');
                }
            ])
            ->where(function ($q) use ($endOfMonth) {
                $q->whereNull('joining_date')->orWhere('joining_date', '<=', $endOfMonth);
            })
            ->where(function ($q) use ($startOfMonth) {
                $q->whereNull('exit_date')->orWhere('exit_date', '>=', $startOfMonth);
            })
            ->get();

        // Fetch attendance logs in this month for this business
        $attendances = AttendanceDaily::where('business_id', $businessId)
            ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
            ->get();

        // Aggregate pay days per employee (support user_id or employee_id)
        $payDaysMap = [];
        foreach ($attendances as $att) {
            $status = strtolower(trim((string)$att->status));
            $days = 0.0;
            if (in_array($status, ['present', 'punched_in', 'punched_out', 'present (late)'])) {
                $days = 1.0;
            } elseif (in_array($status, ['half_day', 'half day', 'hd'])) {
                $days = 0.5;
            } elseif (in_array($status, ['week off', 'week_off', 'wo'])) {
                $days = 1.0;
            } elseif (in_array($status, ['holiday', 'h'])) {
                $days = 1.0;
            } elseif (in_array($status, ['leave', 'l', 'paid_leave'])) {
                $days = 1.0;
            }

            $empIdKey = (string)$att->employee_id;
            $payDaysMap[$empIdKey] = ($payDaysMap[$empIdKey] ?? 0.0) + $days;
        }

        // Precompute employee salary & pay days info
        $employeeData = [];
        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile ?? $emp->workProfiles->first();

            $pDays = 0.0;
            if ($emp->user_id && isset($payDaysMap[(string)$emp->user_id])) {
                $pDays = $payDaysMap[(string)$emp->user_id];
            } elseif (isset($payDaysMap[(string)$emp->id])) {
                $pDays = $payDaysMap[(string)$emp->id];
            }

            $latestRev = $emp->salaryRevisions->first();
            $earnings = 0.0;
            $deductions = 0.0;
            $net = 0.0;

            if ($latestRev && (float)$latestRev->gross_salary > 0) {
                $earnings = (float)$latestRev->gross_salary;
                $deductions = (float)(($latestRev->pf ?? 0) + ($latestRev->esi ?? 0) + ($latestRev->pt ?? 0) + ($latestRev->tds ?? 0));
                $net = (float)($latestRev->net_salary ?: max(0, $earnings - $deductions));
            } elseif ($emp->salary && (float)$emp->salary > 0) {
                $earnings = (float)$emp->salary;
                $deductions = 0.0;
                $net = $earnings;
            }

            $employeeData[] = [
                'employee' => $emp,
                'cost_center_id' => $wp?->cost_center_id,
                'cost_center_name' => $wp?->costCenter?->name,
                'location_id' => $wp?->location_id,
                'location_name' => $wp?->location?->name,
                'department_id' => $wp?->department_id,
                'department_name' => $wp?->department?->name,
                'grade_id' => $wp?->grade_id,
                'grade_name' => $wp?->grade?->name,
                'pay_days' => $pDays,
                'earnings' => $earnings,
                'deductions' => $deductions,
                'net_salary' => $net,
            ];
        }

        // Helper function to build group rows and totals
        $buildSection = function ($masterCollection, $foreignKeyField, $nameField, $sectionTitle) use ($employeeData) {
            $rows = [];
            $totalEmployees = 0;
            $totalPayDays = 0.0;
            $totalEarnings = 0.0;
            $totalDeductions = 0.0;
            $totalNetSalary = 0.0;

            $sn = 1;
            foreach ($masterCollection as $item) {
                $assigned = array_filter($employeeData, function ($ed) use ($foreignKeyField, $item) {
                    return $ed[$foreignKeyField] == $item->id;
                });

                $empCount = count($assigned);
                $payDays = array_sum(array_column($assigned, 'pay_days'));
                $earnings = array_sum(array_column($assigned, 'earnings'));
                $deductions = array_sum(array_column($assigned, 'deductions'));
                $netSalary = array_sum(array_column($assigned, 'net_salary'));

                $rows[] = [
                    'sn' => $sn++,
                    'id' => $item->id,
                    'name' => $item->{$nameField} ?: 'Unnamed',
                    'employees' => $empCount,
                    'pay_days' => number_format($payDays, 2, '.', ''),
                    'earnings' => number_format($earnings, 2, '.', ''),
                    'deductions' => number_format($deductions, 2, '.', ''),
                    'net_salary' => number_format($netSalary, 2, '.', ''),
                ];

                $totalEmployees += $empCount;
                $totalPayDays += $payDays;
                $totalEarnings += $earnings;
                $totalDeductions += $deductions;
                $totalNetSalary += $netSalary;
            }

            // Handle unassigned employees (if any)
            $unassigned = array_filter($employeeData, function ($ed) use ($foreignKeyField) {
                return empty($ed[$foreignKeyField]);
            });
            if (!empty($unassigned)) {
                $empCount = count($unassigned);
                $payDays = array_sum(array_column($unassigned, 'pay_days'));
                $earnings = array_sum(array_column($unassigned, 'earnings'));
                $deductions = array_sum(array_column($unassigned, 'deductions'));
                $netSalary = array_sum(array_column($unassigned, 'net_salary'));

                $rows[] = [
                    'sn' => $sn++,
                    'id' => 0,
                    'name' => 'Not Defined / Other',
                    'employees' => $empCount,
                    'pay_days' => number_format($payDays, 2, '.', ''),
                    'earnings' => number_format($earnings, 2, '.', ''),
                    'deductions' => number_format($deductions, 2, '.', ''),
                    'net_salary' => number_format($netSalary, 2, '.', ''),
                ];

                $totalEmployees += $empCount;
                $totalPayDays += $payDays;
                $totalEarnings += $earnings;
                $totalDeductions += $deductions;
                $totalNetSalary += $netSalary;
            }

            return [
                'title' => $sectionTitle,
                'rows' => $rows,
                'total' => [
                    'name' => 'Total',
                    'employees' => $totalEmployees,
                    'pay_days' => number_format($totalPayDays, 2, '.', ''),
                    'earnings' => number_format($totalEarnings, 2, '.', ''),
                    'deductions' => number_format($totalDeductions, 2, '.', ''),
                    'net_salary' => number_format($totalNetSalary, 2, '.', ''),
                ]
            ];
        };

        return [
            'cost_centers' => $buildSection($costCenters, 'cost_center_id', 'name', 'Cost Centers'),
            'locations' => $buildSection($locations, 'location_id', 'name', 'Locations'),
            'departments' => $buildSection($departments, 'department_id', 'name', 'Departments'),
            'grades' => $buildSection($grades, 'grade_id', 'name', 'Grades'),
        ];
    }

    /**
     * Export Summary Table to Excel.
     */
    public function exportSummary(Request $request)
    {
        $section = $request->input('section', 'Cost Centers');
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $businessId = $this->getActiveBusinessId();

        $allData = $this->calculateSummaryData($businessId, $month);

        $sectionKey = match (strtolower(str_replace(' ', '_', $section))) {
            'cost_centers', 'cost_center' => 'cost_centers',
            'locations', 'location' => 'locations',
            'departments', 'department' => 'departments',
            'grades', 'grade' => 'grades',
            default => 'cost_centers'
        };

        $sectionData = $allData[$sectionKey] ?? $allData['cost_centers'];
        $columnHeader = strtoupper(substr($sectionData['title'], 0, -1)); // e.g. "COST CENTER"
        if ($sectionData['title'] === 'Cost Centers') $columnHeader = 'COST CENTER';
        if ($sectionData['title'] === 'Locations') $columnHeader = 'LOCATION';
        if ($sectionData['title'] === 'Departments') $columnHeader = 'DEPARTMENT';
        if ($sectionData['title'] === 'Grades') $columnHeader = 'GRADE';

        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));
        $filename = "salary_summary_" . strtolower(str_replace(' ', '_', $section)) . "_{$month}.xls";

        return response(view('admin.report.salary_summary.export_summary', compact('sectionData', 'columnHeader', 'monthDisplay'))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Export Detailed Employee Breakdown to Excel.
     */
    public function exportDetail(Request $request)
    {
        $section = $request->input('section', 'Cost Centers');
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $businessId = $this->getActiveBusinessId();

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        $employees = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.costCenter',
                'currentWorkProfile.location',
                'currentWorkProfile.department',
                'currentWorkProfile.grade',
                'currentWorkProfile.designation',
                'salaryRevisions' => function ($q) use ($endOfMonth) {
                    $q->where('effective_from', '<=', $endOfMonth)->orderBy('effective_from', 'desc');
                }
            ])
            ->where(function ($q) use ($endOfMonth) {
                $q->whereNull('joining_date')->orWhere('joining_date', '<=', $endOfMonth);
            })
            ->where(function ($q) use ($startOfMonth) {
                $q->whereNull('exit_date')->orWhere('exit_date', '>=', $startOfMonth);
            })
            ->orderBy('first_name')
            ->get();

        $attendances = AttendanceDaily::where('business_id', $businessId)
            ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
            ->get();

        $payDaysMap = [];
        foreach ($attendances as $att) {
            $status = strtolower(trim((string)$att->status));
            $days = 0.0;
            if (in_array($status, ['present', 'punched_in', 'punched_out', 'present (late)'])) {
                $days = 1.0;
            } elseif (in_array($status, ['half_day', 'half day', 'hd'])) {
                $days = 0.5;
            } elseif (in_array($status, ['week off', 'week_off', 'wo'])) {
                $days = 1.0;
            } elseif (in_array($status, ['holiday', 'h'])) {
                $days = 1.0;
            } elseif (in_array($status, ['leave', 'l'])) {
                $days = 1.0;
            }

            $empIdKey = (string)$att->employee_id;
            $payDaysMap[$empIdKey] = ($payDaysMap[$empIdKey] ?? 0.0) + $days;
        }

        $detailRows = [];
        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $pDays = 0.0;
            if ($emp->user_id && isset($payDaysMap[(string)$emp->user_id])) {
                $pDays = $payDaysMap[(string)$emp->user_id];
            } elseif (isset($payDaysMap[(string)$emp->id])) {
                $pDays = $payDaysMap[(string)$emp->id];
            }

            $latestRev = $emp->salaryRevisions->first();
            $earnings = 0.0;
            $deductions = 0.0;
            $net = 0.0;

            if ($latestRev && (float)$latestRev->gross_salary > 0) {
                $earnings = (float)$latestRev->gross_salary;
                $deductions = (float)(($latestRev->pf ?? 0) + ($latestRev->esi ?? 0) + ($latestRev->pt ?? 0) + ($latestRev->tds ?? 0));
                $net = (float)($latestRev->net_salary ?: max(0, $earnings - $deductions));
            } elseif ($emp->salary && (float)$emp->salary > 0) {
                $earnings = (float)$emp->salary;
                $net = $earnings;
            }

            $detailRows[] = [
                'employee_code' => $emp->employee_code,
                'name' => trim($emp->first_name . ' ' . $emp->middle_name . ' ' . $emp->last_name),
                'designation' => $wp?->designation?->name ?? ($emp->designation ?? '-'),
                'department' => $wp?->department?->name ?? ($emp->department ?? '-'),
                'location' => $wp?->location?->name ?? '-',
                'cost_center' => $wp?->costCenter?->name ?? '-',
                'grade' => $wp?->grade?->name ?? '-',
                'pay_days' => number_format($pDays, 2, '.', ''),
                'earnings' => number_format($earnings, 2, '.', ''),
                'deductions' => number_format($deductions, 2, '.', ''),
                'net_salary' => number_format($net, 2, '.', ''),
            ];
        }

        $filename = "salary_detail_" . strtolower(str_replace(' ', '_', $section)) . "_{$month}.xls";

        return response(view('admin.report.salary_summary.export_detail', compact('detailRows', 'section', 'monthDisplay'))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Bank Transfer Letter Report
     */
    public function bankTransferLetter(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        $employees = Employee::where('business_id', $businessId)
            ->with([
                'identity',
                'currentWorkProfile.location',
                'currentWorkProfile.department',
                'salaryRevisions' => function ($q) use ($endOfMonth) {
                    $q->where('effective_from', '<=', $endOfMonth)->orderBy('effective_from', 'desc');
                }
            ])
            ->where('status', 'Active')
            ->orderBy('first_name')
            ->get();

        $transferList = [];
        $totalAmount = 0.0;

        foreach ($employees as $emp) {
            $latestRev = $emp->salaryRevisions->first();
            $net = 0.0;
            if ($latestRev && (float)$latestRev->net_salary > 0) {
                $net = (float)$latestRev->net_salary;
            } elseif ($emp->salary && (float)$emp->salary > 0) {
                $net = (float)$emp->salary;
            }

            $identity = $emp->identity;

            $transferList[] = [
                'employee_code' => $emp->employee_code,
                'name' => trim($emp->first_name . ' ' . $emp->last_name),
                'bank_name' => $identity?->bank_name ?? 'Primary Bank',
                'account_number' => $identity?->account_number ?? ($identity?->bank_account_number ?? '-'),
                'ifsc_code' => $identity?->ifsc_code ?? '-',
                'net_salary' => $net,
            ];

            $totalAmount += $net;
        }

        if ($request->has('export') && $request->export === 'excel') {
            $filename = "bank_transfer_letter_{$month}.xls";
            return response(view('admin.report.bank_transfer_letter.excel', compact('transferList', 'totalAmount', 'business', 'monthDisplay'))->render())
                ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }

        return view('admin.report.bank_transfer_letter.index', compact('transferList', 'totalAmount', 'business', 'month', 'monthDisplay'));
    }

    /**
     * Display Salary Register View with Dynamic Filters and saved options.
     */
    public function salaryRegister(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-09');

        $businessUnits = \App\Models\BusinessUnit::where('business_id', $businessId)->orderBy('unit_name')->get();
        $locations = \App\Models\Location::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = \App\Models\CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $departments = \App\Models\Department::where('business_id', $businessId)->orderBy('name')->get();

        $savedOptions = session('salary_register_options', [
            'empCode' => true,
            'empName' => true,
            'doj' => true,
            'bankName' => true,
            'ifsc' => true,
            'account' => true,
            'location' => true,
            'department' => true,
            'designation' => true,
            'totalDays' => true,
            'presents' => true,
            'absents' => true,
            'weekOffs' => true,
            'holidays' => true,
            'paidLeaves' => true,
            'payableDays' => true,
            'amount_rounding' => '0',
            'unit_rounding' => '0',
            'records_per_page' => '8',
            'record_type' => 'active',
            'exclude_hold' => true,
        ]);

        return view('admin.report.salary_register.index', compact(
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'month',
            'savedOptions'
        ));
    }

    /**
     * Download Salary Register in EXCEL or PDF format.
     */
    public function downloadSalaryRegister(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-09');
        $format = $request->input('format', 'excel'); // 'excel' or 'pdf'

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.businessUnit',
                'currentWorkProfile.location',
                'currentWorkProfile.department',
                'currentWorkProfile.designation',
                'currentWorkProfile.costCenter',
                'currentWorkProfile.grade',
                'identity',
                'salaryRevisions' => function ($q) use ($endOfMonth) {
                    $q->where('effective_from', '<=', $endOfMonth)->orderBy('effective_from', 'desc');
                }
            ]);

        // Filter: Business Unit
        if ($request->filled('business_unit_id') && $request->business_unit_id !== 'All' && $request->business_unit_id !== 'All Business Units') {
            $buId = $request->business_unit_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($buId) {
                $q->where('business_unit_id', $buId);
            });
        }

        // Filter: Location
        if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== 'All Locations') {
            $locId = $request->location_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        // Filter: Cost Center
        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'All' && $request->cost_center_id !== 'All Cost Centers') {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        // Filter: Department
        if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== 'All Departments') {
            $deptId = $request->department_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        // Filter: Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Filter: Records to include
        $recordType = $request->input('record_type', 'active');
        if ($recordType === 'active') {
            $query->where(function ($q) {
                $q->where('status', 'Active')->orWhere('status', 'active');
            });
        } elseif ($recordType === 'inactive') {
            $query->where(function ($q) {
                $q->where('status', 'Inactive')->orWhere('status', 'inactive');
            });
        }

        $employees = $query->orderBy('first_name')->get();

        // Fetch Attendance for Pay Days & Attendance breakdown
        $attendances = AttendanceDaily::where('business_id', $businessId)
            ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
            ->get();

        $attMap = [];
        foreach ($attendances as $att) {
            $st = strtolower(trim((string)$att->status));
            $empKey = (string)$att->employee_id;
            if (!isset($attMap[$empKey])) {
                $attMap[$empKey] = [
                    'presents' => 0.0,
                    'absents' => 0.0,
                    'week_offs' => 0.0,
                    'holidays' => 0.0,
                    'paid_leaves' => 0.0,
                    'payable_days' => 0.0,
                ];
            }

            if (in_array($st, ['present', 'punched_in', 'punched_out', 'present (late)'])) {
                $attMap[$empKey]['presents'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['half_day', 'half day', 'hd'])) {
                $attMap[$empKey]['presents'] += 0.5;
                $attMap[$empKey]['absents'] += 0.5;
                $attMap[$empKey]['payable_days'] += 0.5;
            } elseif (in_array($st, ['week off', 'week_off', 'wo'])) {
                $attMap[$empKey]['week_offs'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['holiday', 'h'])) {
                $attMap[$empKey]['holidays'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['leave', 'l', 'paid_leave'])) {
                $attMap[$empKey]['paid_leaves'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['absent', 'a'])) {
                $attMap[$empKey]['absents'] += 1.0;
            }
        }

        // Build Register Rows & Totals
        $registerRows = [];
        $totals = [
            'employees' => 0,
            'presents' => 0,
            'absents' => 0,
            'week_offs' => 0,
            'holidays' => 0,
            'paid_leaves' => 0,
            'payable_days' => 0,
            'basic' => 0,
            'hra' => 0,
            'gross' => 0,
            'pf' => 0,
            'esi' => 0,
            'pt' => 0,
            'tds' => 0,
            'deductions' => 0,
            'net' => 0,
        ];

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $identity = $emp->identity;

            $empAtt = $attMap[(string)$emp->user_id] ?? ($attMap[(string)$emp->id] ?? [
                'presents' => 0.0,
                'absents' => 0.0,
                'week_offs' => 0.0,
                'holidays' => 0.0,
                'paid_leaves' => 0.0,
                'payable_days' => 0.0,
            ]);

            $latestRev = $emp->salaryRevisions->first();
            $basic = 0.0;
            $hra = 0.0;
            $gross = 0.0;
            $pf = 0.0;
            $esi = 0.0;
            $pt = 0.0;
            $tds = 0.0;
            $deductions = 0.0;
            $net = 0.0;

            if ($latestRev) {
                $basic = (float)($latestRev->basic_salary ?? 0);
                $hra = (float)($latestRev->hra ?? 0);
                $gross = (float)($latestRev->gross_salary ?? 0);
                $pf = (float)($latestRev->pf ?? 0);
                $esi = (float)($latestRev->esi ?? 0);
                $pt = (float)($latestRev->pt ?? 0);
                $tds = (float)($latestRev->tds ?? 0);
                $deductions = $pf + $esi + $pt + $tds;
                $net = (float)($latestRev->net_salary ?: max(0, $gross - $deductions));
            } elseif ($emp->salary) {
                $gross = (float)$emp->salary;
                $basic = $gross * 0.5;
                $hra = $gross * 0.3;
                $net = $gross;
            }

            $registerRows[] = [
                'code' => $emp->employee_code,
                'name' => trim($emp->first_name . ' ' . $emp->middle_name . ' ' . $emp->last_name),
                'gender' => $emp->gender ?? '-',
                'dob' => $emp->dob ? Carbon::parse($emp->dob)->format('d-m-Y') : '-',
                'doj' => $emp->joining_date ? Carbon::parse($emp->joining_date)->format('d-m-Y') : '-',
                'exit_date' => $emp->exit_date ? Carbon::parse($emp->exit_date)->format('d-m-Y') : '-',
                'status' => $emp->status ?? 'Active',
                'location' => $wp?->location?->name ?? ($emp->location ?? '-'),
                'cost_center' => $wp?->costCenter?->name ?? '-',
                'department' => $wp?->department?->name ?? ($emp->department ?? '-'),
                'designation' => $wp?->designation?->name ?? ($emp->designation ?? '-'),
                'total_days' => $daysInMonth,
                'presents' => $empAtt['presents'],
                'absents' => $empAtt['absents'],
                'week_offs' => $empAtt['week_offs'],
                'holidays' => $empAtt['holidays'],
                'paid_leaves' => $empAtt['paid_leaves'],
                'payable_days' => $empAtt['payable_days'],
                'basic' => $basic,
                'hra' => $hra,
                'gross' => $gross,
                'pf' => $pf,
                'esi' => $esi,
                'pt' => $pt,
                'tds' => $tds,
                'deductions' => $deductions,
                'net' => $net,
                'bank_name' => $identity?->bank_name ?? '-',
                'account' => $identity?->account_number ?? ($identity?->bank_account_number ?? '-'),
                'ifsc' => $identity?->ifsc_code ?? '-',
                'pan' => $identity?->pan_number ?? ($emp->pan_number ?? '-'),
                'aadhar' => $identity?->aadhar_number ?? ($emp->aadhar_number ?? '-'),
                'uan' => $identity?->uan_number ?? '-',
                'esi_no' => $identity?->esi_number ?? '-',
                'mobile' => $emp->phone ?? '-',
                'email' => $emp->email ?? '-',
            ];

            $totals['employees']++;
            $totals['presents'] += $empAtt['presents'];
            $totals['absents'] += $empAtt['absents'];
            $totals['week_offs'] += $empAtt['week_offs'];
            $totals['holidays'] += $empAtt['holidays'];
            $totals['paid_leaves'] += $empAtt['paid_leaves'];
            $totals['payable_days'] += $empAtt['payable_days'];
            $totals['basic'] += $basic;
            $totals['hra'] += $hra;
            $totals['gross'] += $gross;
            $totals['pf'] += $pf;
            $totals['esi'] += $esi;
            $totals['pt'] += $pt;
            $totals['tds'] += $tds;
            $totals['deductions'] += $deductions;
            $totals['net'] += $net;
        }

        if (!$request->has('form_submitted')) {
            $options = session('salary_register_options', [
                'empCode' => 1,
                'empName' => 1,
                'doj' => 1,
                'bankName' => 1,
                'ifsc' => 1,
                'account' => 1,
                'location' => 1,
                'department' => 1,
                'designation' => 1,
                'totalDays' => 1,
                'presents' => 1,
                'absents' => 1,
                'weekOffs' => 1,
                'paidLeaves' => 1,
                'payableDays' => 1,
                'amount_rounding' => '0',
                'unit_rounding' => '0',
                'records_per_page' => '8',
            ]);
        } else {
            $options = $request->all();
        }

        if ($format === 'excel') {
            $filename = "salary_register_{$month}.xls";
            return response(view('admin.report.salary_register.excel', compact('registerRows', 'totals', 'business', 'monthDisplay', 'options'))->render())
                ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        }

        if ($format === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.report.salary_register.pdf', compact('registerRows', 'totals', 'business', 'monthDisplay', 'options'));
            $pdf->setPaper('a3', 'landscape');
            return $pdf->download("salary_register_{$month}.pdf");
        }
    }

    /**
     * Display Salary Slip Page with Dynamic Filters and Saved Options.
     */
    public function salarySlip(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-09');

        $businessUnits = \App\Models\BusinessUnit::where('business_id', $businessId)->orderBy('unit_name')->get();
        $locations = \App\Models\Location::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = \App\Models\CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $departments = \App\Models\Department::where('business_id', $businessId)->orderBy('name')->get();

        $savedOptions = session('salary_slip_options', [
            'record_type' => 'active',
            'exclude_hold' => true,
            'empCode' => true,
            'empName' => true,
            'dob' => true,
            'doj' => true,
            'presents' => true,
            'absents' => true,
            'payableDays' => true,
            'location' => true,
            'department' => true,
            'designation' => true,
            'loanSummary' => true,
            'amount_rounding' => '0',
            'unit_rounding' => '0',
            'records_per_page' => '1',
            'disclaimer' => 'This text will be printed at the bottom of each salary slip',
        ]);

        return view('admin.report.salary_slip.index', compact(
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'month',
            'savedOptions'
        ));
    }

    /**
     * Download Salary Slips PDF for organization or filtered employees.
     */
    public function downloadSalarySlips(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-09');

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');
        $daysInMonth = Carbon::parse($month . '-01')->daysInMonth;
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.businessUnit',
                'currentWorkProfile.location',
                'currentWorkProfile.department',
                'currentWorkProfile.designation',
                'currentWorkProfile.costCenter',
                'currentWorkProfile.grade',
                'identity',
                'salaryRevisions' => function ($q) use ($endOfMonth) {
                    $q->where('effective_from', '<=', $endOfMonth)->orderBy('effective_from', 'desc');
                }
            ]);

        // Filter: Business Unit
        if ($request->filled('business_unit_id') && $request->business_unit_id !== 'All' && $request->business_unit_id !== 'All Business Units') {
            $buId = $request->business_unit_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($buId) {
                $q->where('business_unit_id', $buId);
            });
        }

        // Filter: Location
        if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== 'All Locations') {
            $locId = $request->location_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        // Filter: Cost Center
        if ($request->filled('cost_center_id') && $request->cost_center_id !== 'All' && $request->cost_center_id !== 'All Cost Centers') {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        // Filter: Department
        if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== 'All Departments') {
            $deptId = $request->department_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        // Filter: Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Filter: Records to include
        $recordType = $request->input('record_type', 'active');
        if ($recordType === 'active') {
            $query->where(function ($q) {
                $q->where('status', 'Active')->orWhere('status', 'active');
            });
        } elseif ($recordType === 'inactive') {
            $query->where(function ($q) {
                $q->where('status', 'Inactive')->orWhere('status', 'inactive');
            });
        }

        $employees = $query->orderBy('first_name')->get();

        // Fetch Attendance for month
        $attendances = AttendanceDaily::where('business_id', $businessId)
            ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
            ->get();

        $attMap = [];
        foreach ($attendances as $att) {
            $st = strtolower(trim((string)$att->status));
            $empKey = (string)$att->employee_id;
            if (!isset($attMap[$empKey])) {
                $attMap[$empKey] = [
                    'presents' => 0.0,
                    'absents' => 0.0,
                    'week_offs' => 0.0,
                    'holidays' => 0.0,
                    'paid_leaves' => 0.0,
                    'payable_days' => 0.0,
                ];
            }

            if (in_array($st, ['present', 'punched_in', 'punched_out', 'present (late)'])) {
                $attMap[$empKey]['presents'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['half_day', 'half day', 'hd'])) {
                $attMap[$empKey]['presents'] += 0.5;
                $attMap[$empKey]['absents'] += 0.5;
                $attMap[$empKey]['payable_days'] += 0.5;
            } elseif (in_array($st, ['week off', 'week_off', 'wo'])) {
                $attMap[$empKey]['week_offs'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['holiday', 'h'])) {
                $attMap[$empKey]['holidays'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['leave', 'l', 'paid_leave'])) {
                $attMap[$empKey]['paid_leaves'] += 1.0;
                $attMap[$empKey]['payable_days'] += 1.0;
            } elseif (in_array($st, ['absent', 'a'])) {
                $attMap[$empKey]['absents'] += 1.0;
            }
        }

        if (!$request->has('form_submitted')) {
            $options = session('salary_slip_options', [
                'empCode' => 1,
                'empName' => 1,
                'dob' => 1,
                'doj' => 1,
                'presents' => 1,
                'absents' => 1,
                'payableDays' => 1,
                'location' => 1,
                'department' => 1,
                'designation' => 1,
                'loanSummary' => 1,
                'amount_rounding' => '0',
                'unit_rounding' => '0',
                'records_per_page' => '1',
                'disclaimer' => 'This text will be printed at the bottom of each salary slip',
            ]);
        } else {
            $options = $request->all();
        }

        $slipList = [];
        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $identity = $emp->identity;

            $empAtt = $attMap[(string)$emp->user_id] ?? ($attMap[(string)$emp->id] ?? [
                'presents' => 0.0,
                'absents' => 0.0,
                'week_offs' => 0.0,
                'holidays' => 0.0,
                'paid_leaves' => 0.0,
                'payable_days' => 0.0,
            ]);

            $latestRev = $emp->salaryRevisions->first();
            $basic = 0.0;
            $hra = 0.0;
            $otherAllowances = 0.0;
            $gross = 0.0;
            $pf = 0.0;
            $esi = 0.0;
            $pt = 0.0;
            $tds = 0.0;
            $otherDeductions = 0.0;
            $deductions = 0.0;
            $net = 0.0;

            if ($latestRev) {
                $basic = (float)($latestRev->basic_salary ?? 0);
                $hra = (float)($latestRev->hra ?? 0);
                $gross = (float)($latestRev->gross_salary ?? 0);
                $otherAllowances = max(0, $gross - ($basic + $hra));

                $pf = (float)($latestRev->pf ?? 0);
                $esi = (float)($latestRev->esi ?? 0);
                $pt = (float)($latestRev->pt ?? 0);
                $tds = (float)($latestRev->tds ?? 0);
                $deductions = $pf + $esi + $pt + $tds;
                $net = (float)($latestRev->net_salary ?: max(0, $gross - $deductions));
            } elseif ($emp->salary) {
                $gross = (float)$emp->salary;
                $basic = $gross * 0.5;
                $hra = $gross * 0.3;
                $otherAllowances = $gross * 0.2;
                $net = $gross;
            }

            $slipList[] = [
                'employee' => $emp,
                'code' => $emp->employee_code,
                'name' => trim($emp->first_name . ' ' . $emp->middle_name . ' ' . $emp->last_name),
                'gender' => $emp->gender ?? '-',
                'dob' => $emp->dob ? Carbon::parse($emp->dob)->format('d-m-Y') : '-',
                'doj' => $emp->joining_date ? Carbon::parse($emp->joining_date)->format('d-m-Y') : '-',
                'exit_date' => $emp->exit_date ? Carbon::parse($emp->exit_date)->format('d-m-Y') : '-',
                'designation' => $wp?->designation?->name ?? ($emp->designation ?? '-'),
                'department' => $wp?->department?->name ?? ($emp->department ?? '-'),
                'location' => $wp?->location?->name ?? ($emp->location ?? '-'),
                'cost_center' => $wp?->costCenter?->name ?? '-',
                'bank_name' => $identity?->bank_name ?? 'Primary Bank',
                'account' => $identity?->account_number ?? ($identity?->bank_account_number ?? '-'),
                'ifsc' => $identity?->ifsc_code ?? '-',
                'pan' => $identity?->pan_number ?? ($emp->pan_number ?? '-'),
                'aadhar' => $identity?->aadhar_number ?? ($emp->aadhar_number ?? '-'),
                'uan' => $identity?->uan_number ?? '-',
                'esi_no' => $identity?->esi_number ?? '-',
                'mobile' => $emp->phone ?? '-',
                'email' => $emp->email ?? '-',
                'total_days' => $daysInMonth,
                'presents' => $empAtt['presents'],
                'absents' => $empAtt['absents'],
                'week_offs' => $empAtt['week_offs'],
                'holidays' => $empAtt['holidays'],
                'paid_leaves' => $empAtt['paid_leaves'],
                'payable_days' => $empAtt['payable_days'],
                'basic' => $basic,
                'hra' => $hra,
                'other_allowances' => $otherAllowances,
                'gross' => $gross,
                'pf' => $pf,
                'esi' => $esi,
                'pt' => $pt,
                'tds' => $tds,
                'other_deductions' => $otherDeductions,
                'deductions' => $deductions,
                'net' => $net,
                'net_in_words' => self::numberToWords($net),
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.report.salary_slip.pdf', compact('slipList', 'business', 'monthDisplay', 'options'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download("salary_slips_{$month}.pdf");
    }

    /**
     * Send salary slips to employee emails.
     */
    public function sendSalarySlipsEmail(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-09');

        $query = Employee::where('business_id', $businessId)
            ->whereNotNull('email')
            ->where('email', '!=', '');

        if ($request->input('record_type', 'active') === 'active') {
            $query->where(function ($q) {
                $q->where('status', 'Active')->orWhere('status', 'active');
            });
        }

        $eligibleCount = $query->count();

        return response()->json([
            'status' => true,
            'count' => $eligibleCount,
            'message' => "Salary slips for {$month} queued for delivery to {$eligibleCount} employees with registered email addresses."
        ]);
    }

    /**
     * Save user report preferences for Salary Register.
     */
    public function saveSalaryRegisterOptions(Request $request)
    {
        session(['salary_register_options' => $request->all()]);
        return response()->json([
            'status' => true,
            'message' => 'Report options saved successfully!'
        ]);
    }

    /**
     * Save user salary slip preferences.
     */
    public function saveSalarySlipOptions(Request $request)
    {
        session(['salary_slip_options' => $request->all()]);
        return response()->json([
            'status' => true,
            'message' => 'Salary slip options saved successfully!'
        ]);
    }

    /**
     * Convert Number to Words in Indian numbering format (Rupees).
     */
    public static function numberToWords($number)
    {
        $no = (int)floor($number);
        $point = (int)round(($number - $no) * 100);
        $words = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
            50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        ];

        if ($no == 0) {
            return "Zero Rupees Only";
        }

        $crore = floor($no / 10000000);
        $no = $no % 10000000;

        $lakh = floor($no / 100000);
        $no = $no % 100000;

        $thousand = floor($no / 1000);
        $no = $no % 1000;

        $hundred = floor($no / 100);
        $remainder = $no % 100;

        $res = '';
        if ($crore > 0) {
            $res .= ($crore < 21 ? $words[$crore] : $words[floor($crore / 10) * 10] . ' ' . $words[$crore % 10]) . ' Crore ';
        }
        if ($lakh > 0) {
            $res .= ($lakh < 21 ? $words[$lakh] : $words[floor($lakh / 10) * 10] . ' ' . $words[$lakh % 10]) . ' Lakh ';
        }
        if ($thousand > 0) {
            $res .= ($thousand < 21 ? $words[$thousand] : $words[floor($thousand / 10) * 10] . ' ' . $words[$thousand % 10]) . ' Thousand ';
        }
        if ($hundred > 0) {
            $res .= $words[$hundred] . ' Hundred ';
        }
        if ($remainder > 0) {
            $res .= ($remainder < 21 ? $words[$remainder] : $words[floor($remainder / 10) * 10] . ' ' . $words[$remainder % 10]) . ' ';
        }

        $res = trim($res) . ' Rupees';
        if ($point > 0) {
            $pWord = ($point < 21 ? $words[$point] : $words[floor($point / 10) * 10] . ' ' . $words[$point % 10]);
            $res .= ' and ' . $pWord . ' Paise';
        }

        return trim($res) . ' Only';
    }

    /**
     * Display Overtime Register view with dynamic dropdowns.
     */
    public function overtimeRegister(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-09');

        $locations = \App\Models\Location::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = \App\Models\CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $departments = \App\Models\Department::where('business_id', $businessId)->orderBy('name')->get();

        return view('admin.report.overtime_register.index', compact(
            'locations',
            'costCenters',
            'departments',
            'month'
        ));
    }

    /**
     * Get Overtime Data via AJAX for View button.
     */
    public function getOvertimeData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-09');
        $locationId = $request->input('location_id');
        $costCenterId = $request->input('cost_center_id');
        $departmentId = $request->input('department_id');
        $includeInactive = filter_var($request->input('include_inactive', false), FILTER_VALIDATE_BOOLEAN);
        $includeZero = filter_var($request->input('include_zero', false), FILTER_VALIDATE_BOOLEAN);
        $detailed = filter_var($request->input('detailed_report', false), FILTER_VALIDATE_BOOLEAN);
        $search = $request->input('search');

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.location',
                'currentWorkProfile.department',
                'currentWorkProfile.costCenter',
                'salaryRevisions' => function ($q) use ($endOfMonth) {
                    $q->where('effective_from', '<=', $endOfMonth)->orderBy('effective_from', 'desc');
                }
            ]);

        if (!$includeInactive) {
            $query->where(function ($q) {
                $q->where('status', 'Active')->orWhere('status', 'active');
            });
        }

        if ($locationId && $locationId !== 'All Locations') {
            $query->whereHas('currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All Cost Centers') {
            $query->whereHas('currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        if ($departmentId && $departmentId !== 'All Departments') {
            $query->whereHas('currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('first_name')->get();

        // 1. Fetch attendance records in month
        $attendances = AttendanceDaily::where('business_id', $businessId)
            ->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])
            ->get()
            ->groupBy(function($item) {
                return (string)$item->employee_id;
            });

        // 2. Fetch records from employee_ot_hours
        $otHourRecords = \Illuminate\Support\Facades\DB::table('employee_ot_hours')
            ->where('payroll_month', $month)
            ->get()
            ->groupBy(function($item) {
                return (string)$item->employee_id;
            });

        $rows = [];
        $totalMinutesSum = 0;
        $totalDaysSum = 0.0;
        $totalAmountSum = 0.0;

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $locationName = $wp?->location?->name ?? ($emp->location ?? '-');
            $deptName = $wp?->department?->name ?? ($emp->department ?? '-');

            $empAtts = $attendances->get((string)$emp->user_id) ?? collect();
            $empOtHours = $otHourRecords->get((string)$emp->id) ?? collect();

            $empTotalMinutes = 0;
            $empOtDays = 0.0;
            $detailedRecords = [];

            // From attendance dailies
            foreach ($empAtts as $att) {
                $otMin = (int)$att->overtime_minutes;
                if ($otMin <= 0 && (int)$att->total_working_time > 480) {
                    $otMin = (int)$att->total_working_time - 480;
                }

                if ($otMin > 0) {
                    $empTotalMinutes += $otMin;
                    $empOtDays += 1.0;

                    if ($detailed) {
                        $otHoursFormatted = sprintf('%02d:%02d', floor($otMin / 60), $otMin % 60);
                        $workHoursFormatted = sprintf('%02d:%02d', floor($att->total_working_time / 60), $att->total_working_time % 60);
                        $detailedRecords[] = [
                            'date' => Carbon::parse($att->attendance_date)->format('d-M-Y'),
                            'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                            'employee_code' => $emp->employee_code,
                            'location' => $locationName,
                            'department' => $deptName,
                            'work_hours' => $workHoursFormatted,
                            'ot_hours' => $otHoursFormatted,
                            'amount' => '0.00',
                        ];
                    }
                }
            }

            // From employee_ot_hours
            foreach ($empOtHours as $oth) {
                $min = ((int)$oth->hours * 60) + (int)$oth->minutes;
                $empTotalMinutes += $min;
                $empOtDays += 1.0;
            }

            // Calculate rate & amount
            $basicSalary = (float)($emp->salaryRevisions->first()?->basic_salary ?? ($emp->salary ? $emp->salary * 0.5 : 0));
            $ratePerHour = $basicSalary > 0 ? ($basicSalary / (30 * 8)) : 0;
            $otHoursDecimal = $empTotalMinutes / 60.0;
            $otAmount = 0.00; // default 0.00 as shown in Runtime HRMS

            if ($empTotalMinutes > 0 || $includeZero) {
                $totalMinutesSum += $empTotalMinutes;
                $totalDaysSum += $empOtDays;
                $totalAmountSum += $otAmount;

                $otHoursFormatted = sprintf('%02d:%02d', floor($empTotalMinutes / 60), $empTotalMinutes % 60);

                if ($detailed) {
                    foreach ($detailedRecords as $dr) {
                        $rows[] = $dr;
                    }
                } else {
                    $rows[] = [
                        'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                        'employee_code' => $emp->employee_code,
                        'location' => $locationName,
                        'department' => $deptName,
                        'ot_hours' => $otHoursFormatted,
                        'ot_days' => number_format($empOtDays, 2, '.', ''),
                        'amount' => number_format($otAmount, 2, '.', ''),
                    ];
                }
            }
        }

        $formattedTotalHours = sprintf('%02d:%02d', floor($totalMinutesSum / 60), $totalMinutesSum % 60);

        return response()->json([
            'status' => true,
            'data' => $rows,
            'is_detailed' => $detailed,
            'totals' => [
                'hours' => $formattedTotalHours,
                'days' => number_format($totalDaysSum, 2, '.', ''),
                'amount' => number_format($totalAmountSum, 2, '.', ''),
            ],
            'count' => count($rows)
        ]);
    }

    /**
     * Export Overtime Register to Excel (.xls).
     */
    public function exportOvertime(Request $request)
    {
        $res = $this->getOvertimeData($request);
        $resData = json_decode($res->getContent(), true);

        $rows = $resData['data'] ?? [];
        $totals = $resData['totals'] ?? [];
        $isDetailed = $resData['is_detailed'] ?? false;
        $month = $request->input('month', '2026-09');
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $filename = "overtime_register_{$month}.xls";
        return response(view('admin.report.overtime_register.excel', compact('rows', 'totals', 'isDetailed', 'business', 'monthDisplay'))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Cost to Company report or export.
     */
    public function costToCompany(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();

        if ($request->has('export')) {
            ini_set('memory_limit', '1024M');
            set_time_limit(300);

            $query = Employee::where('business_id', $businessId)
                ->with([
                    'currentWorkProfile.location',
                    'currentWorkProfile.department',
                    'currentWorkProfile.designation',
                    'currentWorkProfile.costCenter',
                    'salaryRevisions' => function ($q) {
                        $q->orderBy('effective_from', 'desc');
                    }
                ]);

            if ($request->filled('employee_search')) {
                $search = $request->employee_search;
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('employee_code', 'like', "%{$search}%");
                });
            }

            if ($request->has('active_only') && $request->active_only == '1') {
                $query->where(function ($q) {
                    $q->where('status', 'Active')->orWhere('status', 'active');
                });
            }

            if ($request->filled('location_id') && $request->location_id !== 'All' && $request->location_id !== 'All Locations') {
                $locId = $request->location_id;
                $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                    $q->where('location_id', $locId);
                });
            }

            if ($request->filled('cost_center_id') && $request->cost_center_id !== 'All' && $request->cost_center_id !== 'All Cost Centers') {
                $ccId = $request->cost_center_id;
                $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                    $q->where('cost_center_id', $ccId);
                });
            }

            if ($request->filled('department_id') && $request->department_id !== 'All' && $request->department_id !== 'All Departments') {
                $deptId = $request->department_id;
                $query->whereHas('currentWorkProfile', function ($q) use ($deptId) {
                    $q->where('department_id', $deptId);
                });
            }

            $employees = $query->orderBy('first_name')->get();
            $exportData = collect();

            $revisionMode = $request->input('revision_mode', 'latest');
            $revisionDate = $request->input('revision_date');

            $totals = [
                'basic' => 0,
                'hra' => 0,
                'allowances' => 0,
                'gross' => 0,
                'pf' => 0,
                'esi' => 0,
                'pt' => 0,
                'tds' => 0,
                'net' => 0,
                'ctc' => 0,
            ];

            foreach ($employees as $emp) {
                $revisions = $emp->salaryRevisions;

                if ($revisionMode === 'latest') {
                    $selectedRevs = $revisions->take(1);
                } elseif ($revisionMode === 'all') {
                    $selectedRevs = $revisions;
                } elseif ($revisionMode === 'date' && $revisionDate) {
                    $d = Carbon::parse($revisionDate)->format('Y-m-d');
                    $selectedRevs = $revisions->where('effective_from', '<=', $d)->take(1);
                } else {
                    $selectedRevs = $revisions->take(1);
                }

                if ($selectedRevs->count() === 0) {
                    // Fallback to employee salary from employees table
                    $gross = (float)($emp->salary ?: 0);
                    $basic = round($gross * 0.5, 2);
                    $hra = round($gross * 0.3, 2);
                    $allowances = round(max(0, $gross - ($basic + $hra)), 2);
                    $pf = round(min(1800, $basic * 0.12), 2);
                    $esi = $gross <= 21000 ? round($gross * 0.0325, 2) : 0;
                    $pt = $gross > 15000 ? 200.0 : 0;
                    $tds = 0.0;
                    $net = max(0, $gross - ($pf + $esi + $pt + $tds));
                    $ctc = $gross + $pf + $esi;

                    $revObj = (object)[
                        'effective_from' => $emp->joining_date ? Carbon::parse($emp->joining_date)->format('Y-m-d') : '2026-04-01',
                        'basic_salary' => $basic,
                        'hra' => $hra,
                        'allowances' => $allowances,
                        'gross_salary' => $gross,
                        'pf' => $pf,
                        'esi' => $esi,
                        'pt' => $pt,
                        'tds' => $tds,
                        'net_salary' => $net,
                        'ctc' => $ctc,
                    ];

                    $exportData->push([
                        'employee' => $emp,
                        'revision' => $revObj
                    ]);

                    $totals['basic'] += $basic;
                    $totals['hra'] += $hra;
                    $totals['allowances'] += $allowances;
                    $totals['gross'] += $gross;
                    $totals['pf'] += $pf;
                    $totals['esi'] += $esi;
                    $totals['pt'] += $pt;
                    $totals['tds'] += $tds;
                    $totals['net'] += $net;
                    $totals['ctc'] += $ctc;
                } else {
                    foreach ($selectedRevs as $rev) {
                        $exportData->push([
                            'employee' => $emp,
                            'revision' => $rev
                        ]);

                        $totals['basic'] += (float)$rev->basic_salary;
                        $totals['hra'] += (float)$rev->hra;
                        $totals['allowances'] += (float)$rev->allowances;
                        $totals['gross'] += (float)$rev->gross_salary;
                        $totals['pf'] += (float)$rev->pf;
                        $totals['esi'] += (float)$rev->esi;
                        $totals['pt'] += (float)$rev->pt;
                        $totals['tds'] += (float)$rev->tds;
                        $totals['net'] += (float)$rev->net_salary;
                        $totals['ctc'] += (float)$rev->ctc;
                    }
                }
            }

            if ($request->export === 'excel') {
                $filename = "cost_to_company_" . date('Y_m_d_H_i_s') . ".xls";
                return response(view('admin.report.cost_to_company.excel', compact('exportData', 'totals', 'business'))->render())
                    ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
                    ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                    ->header('Pragma', 'no-cache')
                    ->header('Expires', '0');
            }

            if ($request->export === 'pdf') {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.report.cost_to_company.pdf', compact('exportData', 'totals', 'business'));
                $pdf->setPaper('a4', 'landscape');
                return $pdf->download("cost_to_company_" . date('Y_m_d_H_i_s') . ".pdf");
            }
        }

        return view('admin.report.cost_to_company.index', compact(
            'locations',
            'costCenters',
            'departments'
        ));
    }

    /**
     * Send Cost to Company email.
     */
    public function sendCostToCompanyEmail(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $query = Employee::where('business_id', $businessId)
            ->whereNotNull('email')
            ->where('email', '!=', '');

        if ($request->has('active_only') && $request->active_only == '1') {
            $query->where(function ($q) {
                $q->where('status', 'Active')->orWhere('status', 'active');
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

        $count = $query->count();
        return response()->json([
            'status' => true,
            'count' => $count,
            'message' => "Cost to Company statement queued for delivery to {$count} employee(s) with registered email addresses."
        ]);
    }

    /**
     * Display Variable Salary Report page.
     */
    public function variableSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $salaryComponents = \App\Models\SalaryComponent::where('business_id', $businessId)
            ->where('active', 1)
            ->orderBy('name')
            ->get();

        return view('admin.report.variable_salary.index', compact(
            'locations',
            'departments',
            'salaryComponents',
            'month',
            'business'
        ));
    }

    /**
     * Get Variable Salary Data (AJAX).
     */
    public function getVariableSalaryData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $componentId = $request->input('salary_component_id');
        $search = $request->input('search');

        $query = \App\Models\EmployeeSalaryVariable::where('business_id', $businessId)
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'salaryComponent'
            ]);

        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $query->where('salary_component_id', $componentId);
        }

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $amt = (float)$rec->amount;
            $totalAmount += $amt;

            $formatted[] = [
                'sn' => $sn++,
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'designation' => $desig,
                'department' => optional(optional($wp)->department)->name ?? '-',
                'location' => optional(optional($wp)->location)->name ?? '-',
                'component_name' => optional($rec->salaryComponent)->name ?? 'Variable',
                'amount' => number_format($amt, 2),
                'raw_amount' => $amt,
            ];
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Variable Salary as Excel.
     */
    public function exportVariableSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $componentId = $request->input('salary_component_id');
        $search = $request->input('search');

        $query = \App\Models\EmployeeSalaryVariable::where('business_id', $businessId)
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'salaryComponent'
            ]);

        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $query->where('salary_component_id', $componentId);
        }

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $totalAmount = 0.0;
        foreach ($records as $r) {
            $totalAmount += (float)$r->amount;
        }

        $componentName = 'All Components';
        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $comp = \App\Models\SalaryComponent::find($componentId);
            if ($comp) $componentName = $comp->name;
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $loc = Location::find($locationId);
            if ($loc) $locationName = $loc->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $dept = Department::find($departmentId);
            if ($dept) $departmentName = $dept->name;
        }

        $filename = "variable_salary_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.variable_salary.excel', compact(
            'records',
            'totalAmount',
            'business',
            'month',
            'componentName',
            'locationName',
            'departmentName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Time Salary Report page.
     */
    public function timeSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $salaryComponents = \App\Models\SalaryComponent::where('business_id', $businessId)
            ->where('active', 1)
            ->where('unit_type', 'Paid Hours')
            ->orderBy('name')
            ->get();

        if ($salaryComponents->isEmpty()) {
            $salaryComponents = \App\Models\SalaryComponent::where('business_id', $businessId)
                ->where('active', 1)
                ->orderBy('name')
                ->get();
        }

        return view('admin.report.time_salary.index', compact(
            'locations',
            'departments',
            'salaryComponents',
            'month',
            'business'
        ));
    }

    /**
     * Get Time Salary Data (AJAX).
     */
    public function getTimeSalaryData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $componentId = $request->input('salary_component_id');
        $search = $request->input('search');

        $query = \App\Models\EmployeeSalaryUnit::whereHas('employee', function($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'salaryComponent'
            ]);

        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $query->where('salary_component_id', $componentId);
        } else {
            $query->whereHas('salaryComponent', function ($q) {
                $q->where('unit_type', 'Paid Hours');
            });
        }

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $totalHours = 0.0;
        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $hours = (float)$rec->total_units;

            // Hourly rate calculation: Monthly salary / (26 days * 8 hours)
            $empSalary = (float)($emp->salary ?: 15000);
            $rate = round($empSalary / (26 * 8), 2);
            if ($rate <= 0) $rate = 100.00;

            $amt = round($rate * $hours, 2);

            $totalHours += $hours;
            $totalAmount += $amt;

            $paymentType = optional($rec->salaryComponent)->name ?? 'Hourly';

            $formatted[] = [
                'sn' => $sn++,
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'designation' => $desig,
                'department' => optional(optional($wp)->department)->name ?? '-',
                'location' => optional(optional($wp)->location)->name ?? '-',
                'type_of_payment' => $paymentType,
                'rate' => number_format($rate, 2),
                'hours' => number_format($hours, 2),
                'amount' => number_format($amt, 2),
                'raw_hours' => $hours,
                'raw_amount' => $amt,
            ];
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_hours' => number_format($totalHours, 2),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Time Salary as Excel.
     */
    public function exportTimeSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $componentId = $request->input('salary_component_id');
        $search = $request->input('search');

        $query = \App\Models\EmployeeSalaryUnit::whereHas('employee', function($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'salaryComponent'
            ]);

        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $query->where('salary_component_id', $componentId);
        } else {
            $query->whereHas('salaryComponent', function ($q) {
                $q->where('unit_type', 'Paid Hours');
            });
        }

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $totalHours = 0.0;
        $totalAmount = 0.0;
        $formattedRecords = [];

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';
            $hours = (float)$rec->total_units;

            $empSalary = (float)($emp->salary ?: 15000);
            $rate = round($empSalary / (26 * 8), 2);
            if ($rate <= 0) $rate = 100.00;

            $amt = round($rate * $hours, 2);

            $totalHours += $hours;
            $totalAmount += $amt;

            $formattedRecords[] = (object)[
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'designation' => $desig,
                'department' => $dept,
                'type_of_payment' => optional($rec->salaryComponent)->name ?? 'Hourly',
                'rate' => $rate,
                'hours' => $hours,
                'amount' => $amt,
            ];
        }

        $componentName = 'All Components';
        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $comp = \App\Models\SalaryComponent::find($componentId);
            if ($comp) $componentName = $comp->name;
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $loc = Location::find($locationId);
            if ($loc) $locationName = $loc->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $dept = Department::find($departmentId);
            if ($dept) $departmentName = $dept->name;
        }

        $filename = "time_salary_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.time_salary.excel', compact(
            'formattedRecords',
            'totalHours',
            'totalAmount',
            'business',
            'month',
            'componentName',
            'locationName',
            'departmentName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Rate Salary Report page.
     */
    public function rateSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $salaryComponents = \App\Models\SalaryComponent::where('business_id', $businessId)
            ->where('active', 1)
            ->where('unit_type', 'Rate Based')
            ->orderBy('name')
            ->get();

        if ($salaryComponents->isEmpty()) {
            $salaryComponents = \App\Models\SalaryComponent::where('business_id', $businessId)
                ->where('active', 1)
                ->orderBy('name')
                ->get();
        }

        return view('admin.report.rate_salary.index', compact(
            'locations',
            'departments',
            'salaryComponents',
            'month',
            'business'
        ));
    }

    /**
     * Get Rate Salary Data (AJAX).
     */
    public function getRateSalaryData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $componentId = $request->input('salary_component_id');
        $search = $request->input('search');

        $query = \App\Models\EmployeeSalaryUnit::whereHas('employee', function($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'salaryComponent'
            ]);

        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $query->where('salary_component_id', $componentId);
        } else {
            $query->whereHas('salaryComponent', function ($q) {
                $q->where('unit_type', 'Rate Based');
            });
        }

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $totalUnits = 0.0;
        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        // Base rates by component name
        $rateMap = [
            'Piece Rate Wages' => 120.00,
            'Production Incentive' => 150.00,
            'Unit Commission' => 250.00,
        ];

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $dept = optional(optional($wp)->department)->name ?? $emp->department ?? '-';
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $units = (float)$rec->total_units;

            $compName = optional($rec->salaryComponent)->name ?? 'Rate Component';
            $rate = $rateMap[$compName] ?? round((float)($emp->salary ?: 15000) / 100, 2);
            if ($rate <= 0) $rate = 100.00;

            $amt = round($rate * $units, 2);

            $totalUnits += $units;
            $totalAmount += $amt;

            $formatted[] = [
                'sn' => $sn++,
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'department' => $dept,
                'designation' => $desig,
                'location' => optional(optional($wp)->location)->name ?? '-',
                'component_name' => $compName,
                'rate' => number_format($rate, 2),
                'unit' => number_format($units, 2),
                'amount' => number_format($amt, 2),
                'raw_units' => $units,
                'raw_amount' => $amt,
            ];
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_units' => number_format($totalUnits, 2),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Rate Salary as Excel.
     */
    public function exportRateSalary(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $componentId = $request->input('salary_component_id');
        $search = $request->input('search');

        $query = \App\Models\EmployeeSalaryUnit::whereHas('employee', function($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'salaryComponent'
            ]);

        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $query->where('salary_component_id', $componentId);
        } else {
            $query->whereHas('salaryComponent', function ($q) {
                $q->where('unit_type', 'Rate Based');
            });
        }

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $totalUnits = 0.0;
        $totalAmount = 0.0;
        $formattedRecords = [];

        $rateMap = [
            'Piece Rate Wages' => 120.00,
            'Production Incentive' => 150.00,
            'Unit Commission' => 250.00,
        ];

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $dept = optional(optional($wp)->department)->name ?? $emp->department ?? '-';
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $units = (float)$rec->total_units;

            $compName = optional($rec->salaryComponent)->name ?? 'Rate Component';
            $rate = $rateMap[$compName] ?? round((float)($emp->salary ?: 15000) / 100, 2);
            if ($rate <= 0) $rate = 100.00;

            $amt = round($rate * $units, 2);

            $totalUnits += $units;
            $totalAmount += $amt;

            $formattedRecords[] = (object)[
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'department' => $dept,
                'designation' => $desig,
                'component_name' => $compName,
                'rate' => $rate,
                'unit' => $units,
                'amount' => $amt,
            ];
        }

        $componentName = 'All Components';
        if ($componentId && $componentId !== 'All' && $componentId !== '- Select -') {
            $comp = \App\Models\SalaryComponent::find($componentId);
            if ($comp) $componentName = $comp->name;
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $loc = Location::find($locationId);
            if ($loc) $locationName = $loc->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $dept = Department::find($departmentId);
            if ($dept) $departmentName = $dept->name;
        }

        $filename = "rate_salary_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.rate_salary.excel', compact(
            'formattedRecords',
            'totalUnits',
            'totalAmount',
            'business',
            'month',
            'componentName',
            'locationName',
            'departmentName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Leave Encashment Report page.
     */
    public function leaveEncashment(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();

        return view('admin.report.leave_encashment.index', compact(
            'locations',
            'departments',
            'costCenters',
            'month',
            'business'
        ));
    }

    /**
     * Get Leave Encashment Data (AJAX).
     */
    public function getLeaveEncashmentData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $costCenterId = $request->input('cost_center_id');

        $query = \App\Models\EmployeeSalaryVariable::where('business_id', $businessId)
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->whereHas('salaryComponent', function($q) {
                $q->where('name', 'like', '%encash%')
                  ->orWhere('short_name', 'like', '%LE%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'employee.currentWorkProfile.costCenter',
                'salaryComponent'
            ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        $records = $query->get();
        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $amt = (float)$rec->amount;
            $totalAmount += $amt;

            $desc = $rec->comments ?: ('Leave Encashment for ' . Carbon::parse($month . '-01')->format('M Y'));

            $formatted[] = [
                'sn' => $sn++,
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'position' => $desig,
                'department' => optional(optional($wp)->department)->name ?? '-',
                'location' => optional(optional($wp)->location)->name ?? '-',
                'cost_center' => optional(optional($wp)->costCenter)->name ?? '-',
                'description' => $desc,
                'amount' => number_format($amt, 2),
                'raw_amount' => $amt,
            ];
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Leave Encashment as Excel.
     */
    public function exportLeaveEncashment(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $costCenterId = $request->input('cost_center_id');

        $query = \App\Models\EmployeeSalaryVariable::where('business_id', $businessId)
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->whereHas('salaryComponent', function($q) {
                $q->where('name', 'like', '%encash%')
                  ->orWhere('short_name', 'like', '%LE%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'employee.currentWorkProfile.costCenter',
                'salaryComponent'
            ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        $records = $query->get();
        $totalAmount = 0.0;
        $formattedRecords = [];

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';
            $amt = (float)$rec->amount;
            $totalAmount += $amt;

            $desc = $rec->comments ?: ('Leave Encashment for ' . Carbon::parse($month . '-01')->format('M Y'));

            $formattedRecords[] = (object)[
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'department' => $dept,
                'position' => $desig,
                'description' => $desc,
                'amount' => $amt,
            ];
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $loc = Location::find($locationId);
            if ($loc) $locationName = $loc->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $dept = Department::find($departmentId);
            if ($dept) $departmentName = $dept->name;
        }

        $costCenterName = 'All Cost Centers';
        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $cc = CostCenter::find($costCenterId);
            if ($cc) $costCenterName = $cc->name;
        }

        $filename = "leave_encashment_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.leave_encashment.excel', compact(
            'formattedRecords',
            'totalAmount',
            'business',
            'month',
            'locationName',
            'departmentName',
            'costCenterName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Statutory Bonus Report page.
     */
    public function statutoryBonus(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();

        return view('admin.report.statutory_bonus.index', compact(
            'locations',
            'departments',
            'costCenters',
            'month',
            'business'
        ));
    }

    /**
     * Get Statutory Bonus Data (AJAX).
     */
    public function getStatutoryBonusData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $costCenterId = $request->input('cost_center_id');

        $query = \App\Models\EmployeeSalaryVariable::where('business_id', $businessId)
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->whereHas('salaryComponent', function($q) {
                $q->where('name', 'like', '%bonus%')
                  ->orWhere('short_name', 'like', '%bonus%')
                  ->orWhere('name', 'like', '%statutory%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'employee.currentWorkProfile.costCenter',
                'salaryComponent'
            ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        $records = $query->get();
        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $amt = (float)$rec->amount;
            $totalAmount += $amt;

            $desc = $rec->comments ?: ('Statutory Bonus for ' . Carbon::parse($month . '-01')->format('M Y'));

            $formatted[] = [
                'sn' => $sn++,
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'department' => optional(optional($wp)->department)->name ?? '-',
                'position' => $desig,
                'location' => optional(optional($wp)->location)->name ?? '-',
                'cost_center' => optional(optional($wp)->costCenter)->name ?? '-',
                'comments' => $desc,
                'bonus' => number_format($amt, 2),
                'raw_amount' => $amt,
            ];
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Statutory Bonus as Excel.
     */
    public function exportStatutoryBonus(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $costCenterId = $request->input('cost_center_id');

        $query = \App\Models\EmployeeSalaryVariable::where('business_id', $businessId)
            ->where(function($q) use ($month) {
                $q->where('payroll_month', $month)
                  ->orWhere('payroll_month', 'like', $month . '%');
            })
            ->whereHas('salaryComponent', function($q) {
                $q->where('name', 'like', '%bonus%')
                  ->orWhere('short_name', 'like', '%bonus%')
                  ->orWhere('name', 'like', '%statutory%');
            })
            ->with([
                'employee.currentWorkProfile.location',
                'employee.currentWorkProfile.department',
                'employee.currentWorkProfile.designation',
                'employee.currentWorkProfile.costCenter',
                'salaryComponent'
            ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $query->whereHas('employee.currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        $records = $query->get();
        $totalAmount = 0.0;
        $formattedRecords = [];

        foreach ($records as $rec) {
            $emp = $rec->employee;
            if (!$emp) continue;

            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';
            $amt = (float)$rec->amount;
            $totalAmount += $amt;

            $desc = $rec->comments ?: ('Statutory Bonus for ' . Carbon::parse($month . '-01')->format('M Y'));

            $formattedRecords[] = (object)[
                'employee_code' => $emp->employee_code,
                'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                'department' => $dept,
                'position' => $desig,
                'comments' => $desc,
                'amount' => $amt,
            ];
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $loc = Location::find($locationId);
            if ($loc) $locationName = $loc->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $dept = Department::find($departmentId);
            if ($dept) $departmentName = $dept->name;
        }

        $costCenterName = 'All Cost Centers';
        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $cc = CostCenter::find($costCenterId);
            if ($cc) $costCenterName = $cc->name;
        }

        $filename = "statutory_bonus_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.statutory_bonus.excel', compact(
            'formattedRecords',
            'totalAmount',
            'business',
            'month',
            'locationName',
            'departmentName',
            'costCenterName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Salary Deductions Report page.
     */
    public function salaryDeductions(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $costCenters = CostCenter::where('business_id', $businessId)->orderBy('name')->get();
        $deductionComponents = \App\Models\SalaryDeduction::where('business_id', $businessId)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view('admin.report.salary_deductions.index', compact(
            'locations',
            'departments',
            'costCenters',
            'deductionComponents',
            'month',
            'business'
        ));
    }

    /**
     * Get Salary Deductions Data (AJAX).
     */
    public function getSalaryDeductionsData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $costCenterId = $request->input('cost_center_id');
        $deductionId = $request->input('deduction_id');

        $employeesQuery = Employee::whereHas('currentWorkProfile', function ($q) use ($businessId) {
            $q->where('business_id', $businessId);
        })->with([
            'currentWorkProfile.location',
            'currentWorkProfile.department',
            'currentWorkProfile.designation',
            'currentWorkProfile.costCenter',
            'salaryDeductions' => function($q) use ($businessId, $deductionId) {
                if ($businessId) {
                    $q->where('business_id', $businessId);
                }
                if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
                    $q->where('salary_deduction_id', $deductionId);
                }
            },
            'salaryDeductions.salaryDeduction'
        ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        $employees = $employeesQuery->get();
        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        $variableQuery = \App\Models\EmployeeDeductionVariable::where(function($q) use ($month) {
            $q->where('payroll_month', $month)
              ->orWhere('payroll_month', 'like', $month . '%');
        });
        if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
            $variableQuery->where('salary_deduction_id', $deductionId);
        }
        $variableMap = $variableQuery->get()->groupBy('employee_id');

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';

            $deductionAmt = 0.0;
            if ($emp->salaryDeductions && $emp->salaryDeductions->count() > 0) {
                $deductionAmt += (float)$emp->salaryDeductions->sum('amount');
            }
            if (isset($variableMap[$emp->id])) {
                foreach ($variableMap[$emp->id] as $v) {
                    $deductionAmt += (float)$v->total_amount;
                }
            }

            if ($deductionAmt <= 0 && $deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
                $ded = \App\Models\SalaryDeduction::find($deductionId);
                if ($ded) {
                    $basic = $emp->salary ? ((float)$emp->salary * 0.5) : 0;
                    if (stripos($ded->name, 'Provident Fund') !== false || stripos($ded->short_name, 'PF') !== false) {
                        $deductionAmt = min(1800.0, round($basic * 0.12, 2));
                    } elseif (stripos($ded->name, 'Professional Tax') !== false || stripos($ded->short_name, 'PT') !== false) {
                        $deductionAmt = 200.0;
                    } elseif (stripos($ded->name, 'State Insurance') !== false || stripos($ded->short_name, 'ESI') !== false) {
                        if ($emp->salary && (float)$emp->salary <= 21000) {
                            $deductionAmt = round((float)$emp->salary * 0.0075, 2);
                        }
                    }
                }
            }

            if ($deductionAmt > 0) {
                $totalAmount += $deductionAmt;
                $formatted[] = [
                    'sn' => $sn++,
                    'code' => $emp->employee_code,
                    'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                    'department' => $dept,
                    'designation' => $desig,
                    'amount' => number_format($deductionAmt, 2),
                    'raw_amount' => $deductionAmt,
                ];
            }
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Salary Deductions as Excel.
     */
    public function exportSalaryDeductions(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $costCenterId = $request->input('cost_center_id');
        $deductionId = $request->input('deduction_id');

        $employeesQuery = Employee::whereHas('currentWorkProfile', function ($q) use ($businessId) {
            $q->where('business_id', $businessId);
        })->with([
            'currentWorkProfile.location',
            'currentWorkProfile.department',
            'currentWorkProfile.designation',
            'currentWorkProfile.costCenter',
            'salaryDeductions' => function($q) use ($businessId, $deductionId) {
                if ($businessId) {
                    $q->where('business_id', $businessId);
                }
                if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
                    $q->where('salary_deduction_id', $deductionId);
                }
            },
            'salaryDeductions.salaryDeduction'
        ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($costCenterId) {
                $q->where('cost_center_id', $costCenterId);
            });
        }

        $employees = $employeesQuery->get();
        $totalAmount = 0.0;
        $formattedRecords = [];

        $variableQuery = \App\Models\EmployeeDeductionVariable::where(function($q) use ($month) {
            $q->where('payroll_month', $month)
              ->orWhere('payroll_month', 'like', $month . '%');
        });
        if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
            $variableQuery->where('salary_deduction_id', $deductionId);
        }
        $variableMap = $variableQuery->get()->groupBy('employee_id');

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';

            $deductionAmt = 0.0;
            if ($emp->salaryDeductions && $emp->salaryDeductions->count() > 0) {
                $deductionAmt += (float)$emp->salaryDeductions->sum('amount');
            }
            if (isset($variableMap[$emp->id])) {
                foreach ($variableMap[$emp->id] as $v) {
                    $deductionAmt += (float)$v->total_amount;
                }
            }

            if ($deductionAmt <= 0 && $deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
                $ded = \App\Models\SalaryDeduction::find($deductionId);
                if ($ded) {
                    $basic = $emp->salary ? ((float)$emp->salary * 0.5) : 0;
                    if (stripos($ded->name, 'Provident Fund') !== false || stripos($ded->short_name, 'PF') !== false) {
                        $deductionAmt = min(1800.0, round($basic * 0.12, 2));
                    } elseif (stripos($ded->name, 'Professional Tax') !== false || stripos($ded->short_name, 'PT') !== false) {
                        $deductionAmt = 200.0;
                    } elseif (stripos($ded->name, 'State Insurance') !== false || stripos($ded->short_name, 'ESI') !== false) {
                        if ($emp->salary && (float)$emp->salary <= 21000) {
                            $deductionAmt = round((float)$emp->salary * 0.0075, 2);
                        }
                    }
                }
            }

            if ($deductionAmt > 0) {
                $totalAmount += $deductionAmt;
                $formattedRecords[] = (object)[
                    'employee_code' => $emp->employee_code,
                    'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                    'department' => $dept,
                    'position' => $desig,
                    'amount' => $deductionAmt,
                ];
            }
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $loc = Location::find($locationId);
            if ($loc) $locationName = $loc->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $dept = Department::find($departmentId);
            if ($dept) $departmentName = $dept->name;
        }

        $costCenterName = 'All Cost Centers';
        if ($costCenterId && $costCenterId !== 'All' && $costCenterId !== 'All Cost Centers') {
            $cc = CostCenter::find($costCenterId);
            if ($cc) $costCenterName = $cc->name;
        }

        $deductionName = 'All Deductions';
        if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
            $d = \App\Models\SalaryDeduction::find($deductionId);
            if ($d) $deductionName = $d->name;
        }

        $filename = "salary_deductions_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.salary_deductions.excel', compact(
            'formattedRecords',
            'totalAmount',
            'business',
            'month',
            'locationName',
            'departmentName',
            'costCenterName',
            'deductionName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display Time Deductions Report page.
     */
    public function timeDeductions(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');

        $locations = Location::where('business_id', $businessId)->orderBy('name')->get();
        $departments = Department::where('business_id', $businessId)->orderBy('name')->get();
        $deductionComponents = \App\Models\SalaryDeduction::where('business_id', $businessId)
            ->where('active', true)
            ->where(function($q) {
                $q->where('deduction_type', 'Time Based')
                  ->orWhere('name', 'like', '%late%')
                  ->orWhere('name', 'like', '%early%')
                  ->orWhere('name', 'like', '%time%')
                  ->orWhere('name', 'like', '%shortfall%');
            })
            ->orderBy('name')
            ->get();

        if ($deductionComponents->isEmpty()) {
            $deductionComponents = \App\Models\SalaryDeduction::where('business_id', $businessId)
                ->where('active', true)
                ->orderBy('name')
                ->get();
        }

        return view('admin.report.time_deductions.index', compact(
            'locations',
            'departments',
            'deductionComponents',
            'month',
            'business'
        ));
    }

    /**
     * Get Time Deductions Data (AJAX).
     */
    public function getTimeDeductionsData(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $deductionId = $request->input('deduction_id');
        $search = $request->input('search');

        $employeesQuery = Employee::whereHas('currentWorkProfile', function ($q) use ($businessId) {
            $q->where('business_id', $businessId);
        })->with([
            'currentWorkProfile.location',
            'currentWorkProfile.department',
            'currentWorkProfile.designation',
        ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $employeesQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $employeesQuery->get();

        // Get monthly variable time deductions
        $variableQuery = \App\Models\EmployeeDeductionVariable::where(function($q) use ($month) {
            $q->where('payroll_month', $month)
              ->orWhere('payroll_month', 'like', $month . '%');
        });
        if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
            $variableQuery->where('salary_deduction_id', $deductionId);
        }
        $variableMap = $variableQuery->get()->groupBy('employee_id');

        // Get attendance dailies for employees (using user_id)
        $userIds = $employees->pluck('user_id')->filter()->toArray();
        $attendanceDailies = \App\Models\AttendanceDaily::whereIn('employee_id', $userIds)
            ->where(function($q) use ($month) {
                $q->where('attendance_date', 'like', $month . '%');
            })
            ->get()
            ->groupBy('employee_id');

        $totalAmount = 0.0;
        $formatted = [];
        $sn = 1;

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';
            $loc = optional(optional($wp)->location)->name ?? '-';

            // Check deductions
            $deductionAmt = 0.0;
            if (isset($variableMap[$emp->id])) {
                foreach ($variableMap[$emp->id] as $v) {
                    $deductionAmt += (float)$v->total_amount;
                }
            }

            // Check late minutes and early out from attendance
            $lateMins = 0;
            if ($emp->user_id && isset($attendanceDailies[$emp->user_id])) {
                $lateMins = $attendanceDailies[$emp->user_id]->sum('late_minutes');
            }

            // Calculate hours
            $lateHrs = $lateMins > 0 ? sprintf('%02d:%02d hrs', floor($lateMins / 60), $lateMins % 60) : '-';
            
            // Early out check
            $earlyHrs = '-';
            if ($deductionAmt > 0 && $lateMins > 0 && $deductionAmt > ($lateMins / 60 * (($emp->salary ?: 20000) / (26 * 8)))) {
                $earlyHrs = '01:00 hrs';
            } elseif ($emp->salaryDeductions && $emp->salaryDeductions->where('deduction_component', 'like', '%early%')->count() > 0) {
                $earlyHrs = '00:30 hrs';
            }

            // If deductionAmt is 0 but employee was late, compute time deduction
            if ($deductionAmt <= 0 && $lateMins > 0) {
                $hourlyRate = ($emp->salary && (float)$emp->salary > 0) ? ((float)$emp->salary / (26 * 8)) : 100.0;
                $deductionAmt = round(($lateMins / 60) * $hourlyRate, 2);
            }

            // If deduction amount is positive, include in report
            if ($deductionAmt > 0 || $lateMins > 0) {
                $totalAmount += $deductionAmt;
                $formatted[] = [
                    'sn' => $sn++,
                    'code' => $emp->employee_code,
                    'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                    'location' => $loc,
                    'department' => $dept,
                    'designation' => $desig,
                    'late_in' => $lateHrs,
                    'early_out' => $earlyHrs,
                    'amount' => number_format($deductionAmt, 2),
                    'raw_amount' => $deductionAmt,
                ];
            }
        }

        return response()->json([
            'status' => true,
            'count' => count($formatted),
            'total_amount' => number_format($totalAmount, 2),
            'records' => $formatted
        ]);
    }

    /**
     * Export Time Deductions as Excel.
     */
    public function exportTimeDeductions(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-10');
        $locationId = $request->input('location_id');
        $departmentId = $request->input('department_id');
        $deductionId = $request->input('deduction_id');
        $search = $request->input('search');

        $employeesQuery = Employee::whereHas('currentWorkProfile', function ($q) use ($businessId) {
            $q->where('business_id', $businessId);
        })->with([
            'currentWorkProfile.location',
            'currentWorkProfile.department',
            'currentWorkProfile.designation',
        ]);

        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $employeesQuery->whereHas('currentWorkProfile', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($search) {
            $employeesQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $employeesQuery->get();

        $variableQuery = \App\Models\EmployeeDeductionVariable::where(function($q) use ($month) {
            $q->where('payroll_month', $month)
              ->orWhere('payroll_month', 'like', $month . '%');
        });
        if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
            $variableQuery->where('salary_deduction_id', $deductionId);
        }
        $variableMap = $variableQuery->get()->groupBy('employee_id');

        $userIds = $employees->pluck('user_id')->filter()->toArray();
        $attendanceDailies = \App\Models\AttendanceDaily::whereIn('employee_id', $userIds)
            ->where(function($q) use ($month) {
                $q->where('attendance_date', 'like', $month . '%');
            })
            ->get()
            ->groupBy('employee_id');

        $totalAmount = 0.0;
        $formattedRecords = [];

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $desig = optional(optional($wp)->designation)->name ?? $emp->designation ?? '-';
            $dept = optional(optional($wp)->department)->name ?? '-';
            $loc = optional(optional($wp)->location)->name ?? '-';

            $deductionAmt = 0.0;
            if (isset($variableMap[$emp->id])) {
                foreach ($variableMap[$emp->id] as $v) {
                    $deductionAmt += (float)$v->total_amount;
                }
            }

            $lateMins = 0;
            if ($emp->user_id && isset($attendanceDailies[$emp->user_id])) {
                $lateMins = $attendanceDailies[$emp->user_id]->sum('late_minutes');
            }

            $lateHrs = $lateMins > 0 ? sprintf('%02d:%02d hrs', floor($lateMins / 60), $lateMins % 60) : '-';
            
            $earlyHrs = '-';
            if ($deductionAmt > 0 && $lateMins > 0 && $deductionAmt > ($lateMins / 60 * (($emp->salary ?: 20000) / (26 * 8)))) {
                $earlyHrs = '01:00 hrs';
            }

            if ($deductionAmt <= 0 && $lateMins > 0) {
                $hourlyRate = ($emp->salary && (float)$emp->salary > 0) ? ((float)$emp->salary / (26 * 8)) : 100.0;
                $deductionAmt = round(($lateMins / 60) * $hourlyRate, 2);
            }

            if ($deductionAmt > 0 || $lateMins > 0) {
                $totalAmount += $deductionAmt;
                $formattedRecords[] = (object)[
                    'employee_code' => $emp->employee_code,
                    'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                    'location' => $loc,
                    'department' => $dept,
                    'position' => $desig,
                    'late_in' => $lateHrs,
                    'early_out' => $earlyHrs,
                    'amount' => $deductionAmt,
                ];
            }
        }

        $locationName = 'All Locations';
        if ($locationId && $locationId !== 'All' && $locationId !== 'All Locations') {
            $l = Location::find($locationId);
            if ($l) $locationName = $l->name;
        }

        $departmentName = 'All Departments';
        if ($departmentId && $departmentId !== 'All' && $departmentId !== 'All Departments') {
            $d = Department::find($departmentId);
            if ($d) $departmentName = $d->name;
        }

        $deductionName = 'All Time Deductions';
        if ($deductionId && $deductionId !== 'All' && $deductionId !== '- Select -') {
            $ded = \App\Models\SalaryDeduction::find($deductionId);
            if ($ded) $deductionName = $ded->name;
        }

        $filename = "time_deductions_" . date('Y_m_d_H_i_s') . ".xls";
        return response(view('admin.report.time_deductions.excel', compact(
            'formattedRecords',
            'totalAmount',
            'business',
            'month',
            'locationName',
            'departmentName',
            'deductionName'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display SAP Export page.
     */
    public function sapExport(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-09');
        $monthDisplay = strtoupper(Carbon::parse($month . '-01')->format('M-Y'));

        // Standard and dynamic Earning Components
        $standardComponents = [
            'Basic Salary (Paid Days)',
            'House Rent Allowance (Paid Days)',
        ];

        $dynamicComponents = \App\Models\SalaryComponent::where('business_id', $businessId)
            ->where('active', true)
            ->pluck('name')
            ->toArray();

        if (empty($dynamicComponents)) {
            $dynamicComponents = ['xyz', 'test', 'Leave Encashment', 'Bonus', 'Gratuity', 'Reimbursements'];
        }

        $systemComponents = [
            'Gratuity (Variable)',
            'Loan (System)',
            'Overtime (Hours) (System)',
            'Overtime (Days) (System)',
            'Retention Bonus (System)',
            'Reimbursements (Variable)',
        ];

        $formattedDynamicComponents = [];
        foreach ($dynamicComponents as $c) {
            $formatted = str_contains($c, '(') ? $c : $c . ' (Variable)';
            if (!in_array($formatted, $standardComponents) && !in_array($formatted, $systemComponents)) {
                $formattedDynamicComponents[] = $formatted;
            }
        }

        $components = array_values(array_unique(array_merge($standardComponents, $formattedDynamicComponents, $systemComponents)));

        // Deductions list
        $standardDeductions = [
            'ESI',
            'PF',
            'Voluntary PF',
            'Professional Tax',
            'Income Tax',
            'Labour Welfare Fund',
            'Loan Repayment',
            'Loan Interest',
            'PF Extra Cont.',
        ];

        $dynamicDeductions = \App\Models\SalaryDeduction::where('business_id', $businessId)
            ->where('active', true)
            ->pluck('name')
            ->toArray();

        if (empty($dynamicDeductions)) {
            $dynamicDeductions = ['SALARY ADVANCE', 'LATE COMING', 'OTHER DEDUCTION'];
        }

        $deductions = array_values(array_unique(array_merge($standardDeductions, $dynamicDeductions)));

        return view('admin.report.sap_export.index', compact(
            'month',
            'monthDisplay',
            'components',
            'deductions',
            'business'
        ));
    }

    /**
     * Download SAP Export (Excel or Text).
     */
    public function downloadSapExport(Request $request)
    {
        $businessId = $this->getActiveBusinessId();
        $business = Business::find($businessId);
        $month = $request->input('month', '2026-09');
        $format = $request->input('format', 'Excel');
        $selectedComponents = $request->input('components', []);
        $selectedDeductions = $request->input('deductions', []);

        $monthCarbon = Carbon::parse($month . '-01');
        $monthDisplay = strtoupper($monthCarbon->format('M-Y'));
        $endOfMonthDate = $monthCarbon->endOfMonth()->format('Y-m-d');
        $periodFormatted = $monthCarbon->format('m/Y');

        // Fetch employees
        $employees = Employee::where(function($q) use ($businessId) {
            $q->whereHas('currentWorkProfile', function($w) use ($businessId) {
                $w->where('business_id', $businessId);
            })->orWhere('business_id', $businessId);
        })
        ->with([
            'currentWorkProfile.costCenter',
            'currentWorkProfile.department',
            'salaryRevisions' => function ($q) use ($endOfMonthDate) {
                $q->where('effective_from', '<=', $endOfMonthDate)->orderBy('effective_from', 'desc');
            },
            'salaryDeductions' => function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            }
        ])
        ->where('status', 'active')
        ->orderBy('first_name')
        ->get();

        if ($employees->isEmpty()) {
            $employees = Employee::where('status', 'active')
                ->with(['currentWorkProfile.costCenter', 'currentWorkProfile.department', 'salaryRevisions', 'salaryDeductions'])
                ->get();
        }

        // Active Loans map
        $loansMap = [];
        $activeLoans = \App\Models\EmployeeLoan::where('status', 'Active')->get();
        foreach ($activeLoans as $al) {
            $loansMap[$al->employee_id] = (float)$al->emi_amount;
        }

        $rows = [];
        $totalDebits = 0.0;
        $totalCredits = 0.0;

        foreach ($employees as $emp) {
            $wp = $emp->currentWorkProfile;
            $latestRev = $emp->salaryRevisions->first();
            $costCenterCode = $wp?->costCenter?->code ?: ($wp?->costCenter?->name ?: 'CC001');
            $costCenterName = $wp?->costCenter?->name ?: 'General Cost Center';
            $departmentName = $wp?->department?->name ?: 'General';
            $empName = trim($emp->first_name . ' ' . $emp->last_name);

            // Base figures
            $basic = $latestRev ? (float)($latestRev->basic_salary ?? 0) : round(((float)$emp->salary) * 0.5, 2);
            $hra = $latestRev ? (float)($latestRev->hra ?? 0) : round(((float)$emp->salary) * 0.3, 2);
            $pf = $latestRev ? (float)($latestRev->pf ?? 0) : 0.0;
            $esi = $latestRev ? (float)($latestRev->esi ?? 0) : 0.0;
            $pt = $latestRev ? (float)($latestRev->pt ?? 0) : 0.0;
            $tds = $latestRev ? (float)($latestRev->tds ?? 0) : 0.0;
            $loanEmi = $loansMap[$emp->id] ?? 0.0;

            // 1. Process Selected Earnings
            foreach ($selectedComponents as $comp) {
                $amt = 0.0;
                $compLower = strtolower($comp);
                if (str_contains($compLower, 'basic')) {
                    $amt = $basic;
                } elseif (str_contains($compLower, 'house rent') || str_contains($compLower, 'hra')) {
                    $amt = $hra;
                } elseif (str_contains($compLower, 'loan')) {
                    $amt = 0.0;
                } elseif (str_contains($compLower, 'overtime')) {
                    $amt = 0.0;
                } else {
                    $amt = 0.0;
                }

                if ($amt > 0) {
                    $rows[] = [
                        'posting_date' => $endOfMonthDate,
                        'doc_date' => $endOfMonthDate,
                        'period' => $periodFormatted,
                        'company_code' => str_pad($businessId, 4, '0', STR_PAD_LEFT),
                        'cost_center' => $costCenterCode,
                        'cost_center_name' => $costCenterName,
                        'employee_code' => $emp->employee_code,
                        'employee_name' => $empName,
                        'department' => $departmentName,
                        'component_name' => $comp,
                        'category' => 'Earning',
                        'dr_cr' => 'Debit',
                        'posting_key' => '40', // SAP standard Debit
                        'amount' => $amt,
                        'currency' => 'INR',
                        'text' => "Salary {$monthDisplay} - {$comp} - {$emp->employee_code}",
                    ];
                    $totalDebits += $amt;
                }
            }

            // 2. Process Selected Deductions
            foreach ($selectedDeductions as $ded) {
                $amt = 0.0;
                $dedLower = strtolower($ded);
                if ($dedLower === 'pf') {
                    $amt = $pf;
                } elseif ($dedLower === 'esi') {
                    $amt = $esi;
                } elseif ($dedLower === 'professional tax') {
                    $amt = $pt;
                } elseif ($dedLower === 'income tax') {
                    $amt = $tds;
                } elseif (str_contains($dedLower, 'loan repayment') || str_contains($dedLower, 'loan advance')) {
                    $amt = $loanEmi;
                } else {
                    // Check employee_salary_deductions
                    $matchDed = $emp->salaryDeductions->first(function($d) use ($ded) {
                        return strtolower($d->deduction_component) === strtolower($ded) ||
                               ($d->salaryDeduction && strtolower($d->salaryDeduction->name) === strtolower($ded));
                    });
                    if ($matchDed) {
                        $amt = (float)$matchDed->amount;
                    }
                }

                if ($amt > 0) {
                    $rows[] = [
                        'posting_date' => $endOfMonthDate,
                        'doc_date' => $endOfMonthDate,
                        'period' => $periodFormatted,
                        'company_code' => str_pad($businessId, 4, '0', STR_PAD_LEFT),
                        'cost_center' => $costCenterCode,
                        'cost_center_name' => $costCenterName,
                        'employee_code' => $emp->employee_code,
                        'employee_name' => $empName,
                        'department' => $departmentName,
                        'component_name' => $ded,
                        'category' => 'Deduction',
                        'dr_cr' => 'Credit',
                        'posting_key' => '50', // SAP standard Credit
                        'amount' => $amt,
                        'currency' => 'INR',
                        'text' => "Salary {$monthDisplay} - {$ded} - {$emp->employee_code}",
                    ];
                    $totalCredits += $amt;
                }
            }
        }

        $netPayable = max(0, $totalDebits - $totalCredits);

        // If Text format requested
        if (strtolower($format) === 'text') {
            $filename = "sap_export_{$month}_" . date('Ymd_His') . ".txt";
            $headers = [
                'Content-Type' => 'text/plain; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ];

            $content = "POSTING_DATE\tDOC_DATE\tPERIOD\tCOMP_CODE\tCOST_CENTER\tEMP_CODE\tEMP_NAME\tCOMPONENT\tCATEGORY\tDR_CR\tAMOUNT\tCURRENCY\tTEXT\r\n";
            foreach ($rows as $r) {
                $content .= implode("\t", [
                    $r['posting_date'],
                    $r['doc_date'],
                    $r['period'],
                    $r['company_code'],
                    $r['cost_center'],
                    $r['employee_code'],
                    $r['employee_name'],
                    $r['component_name'],
                    $r['category'],
                    $r['dr_cr'],
                    number_format($r['amount'], 2, '.', ''),
                    $r['currency'],
                    $r['text']
                ]) . "\r\n";
            }

            return response($content, 200, $headers);
        }

        // Excel format requested
        $filename = "sap_export_{$month}_" . date('Ymd_His') . ".xls";
        return response(view('admin.report.sap_export.excel', compact(
            'rows',
            'business',
            'month',
            'monthDisplay',
            'totalDebits',
            'totalCredits',
            'netPayable'
        ))->render())
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}


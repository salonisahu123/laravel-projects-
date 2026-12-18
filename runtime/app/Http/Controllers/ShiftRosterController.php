<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\ShiftRoster;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\CostCenter;
use App\Models\Department;

class ShiftRosterController extends Controller
{
    protected function getActiveBusinessId()
    {
        return session('current_business_id') 
            ?? session('active_business_id') 
            ?? (Auth::check() ? (Auth::user()->active_business_id ?? Auth::user()->business_id) : 7)
            ?? 7;
    }

    public function index(Request $request)
    {
        $business_id = $this->getActiveBusinessId();

        // 7-day weekly view configuration
        if ($request->filled('start_date')) {
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
        } elseif ($request->filled('month') && $request->filled('year')) {
            $startDate = Carbon::createFromDate($request->input('year'), $request->input('month'), 1)->startOfDay();
        } else {
            // Default to today's date (2026-10-22)
            $startDate = Carbon::now()->startOfDay();
            if ($startDate->format('Y') !== '2026') {
                $startDate = Carbon::create(2026, 10, 22)->startOfDay();
            }
        }

        $endDate = $startDate->copy()->addDays(6)->endOfDay();
        $prevWeekStart = $startDate->copy()->subDays(7)->format('Y-m-d');
        $nextWeekStart = $startDate->copy()->addDays(7)->format('Y-m-d');
        $weekLabel = 'Week ' . $startDate->format('d/m') . ' to ' . $endDate->format('d/m');

        // Build 7 calendar days
        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $startDate->copy()->addDays($i);
            $weekDays[] = [
                'date' => $d->format('Y-m-d'),
                'day_name' => strtoupper($d->format('D')),
                'formatted' => strtoupper($d->format('D')) . ', ' . $d->format('d/m'),
                'is_weekend' => $d->isWeekend(),
            ];
        }

        // Dropdown filter options
        $businessUnits = BusinessUnit::where('business_id', $business_id)->orderBy('unit_name')->get();
        if ($businessUnits->isEmpty()) {
            $businessUnits = BusinessUnit::all();
        }

        $locations = Location::where('business_id', $business_id)->orderBy('name')->get();
        if ($locations->isEmpty()) {
            $locations = Location::all();
        }

        $costCenters = CostCenter::where('business_id', $business_id)->orderBy('name')->get();
        if ($costCenters->isEmpty()) {
            $costCenters = CostCenter::all();
        }

        $departments = Department::where('business_id', $business_id)->orderBy('name')->get();
        if ($departments->isEmpty()) {
            $departments = Department::all();
        }

        // Query active employees
        $employeesQuery = Employee::where('business_id', $business_id)
            ->where(function($q) {
                $q->whereNull('status')->orWhereIn('status', ['Active', 'active', 'ACTIVE']);
            });

        // Filter: Business Unit
        if ($request->filled('business_unit_id')) {
            $employeesQuery->whereHas('currentWorkProfile', function($q) use ($request) {
                $q->where('business_unit_id', $request->input('business_unit_id'));
            });
        }

        // Filter: Location
        if ($request->filled('location_id')) {
            $employeesQuery->whereHas('currentWorkProfile', function($q) use ($request) {
                $q->where('location_id', $request->input('location_id'));
            });
        }

        // Filter: Cost Center
        if ($request->filled('cost_center_id')) {
            $employeesQuery->whereHas('currentWorkProfile', function($q) use ($request) {
                $q->where('cost_center_id', $request->input('cost_center_id'));
            });
        }

        // Filter: Department
        if ($request->filled('department_id')) {
            $deptId = $request->input('department_id');
            $deptObj = Department::find($deptId);
            $deptName = $deptObj ? $deptObj->name : null;

            $employeesQuery->where(function($q) use ($deptId, $deptName) {
                $q->whereHas('currentWorkProfile', function($sub) use ($deptId) {
                    $sub->where('department_id', $deptId);
                });
                if ($deptName) {
                    $q->orWhere('department', $deptName);
                }
            });
        }

        // Filter: Search Employee (Name or Code)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $employeesQuery->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Pagination: 20 employees per page
        $perPage = (int)$request->input('per_page', 20);
        $employees = $employeesQuery->orderBy('first_name')->paginate($perPage)->withQueryString();

        // Shifts for this business
        $shifts = Shift::where('business_id', $business_id)->get();
        if ($shifts->isEmpty()) {
            $shifts = Shift::all();
        }

        $employeeIds = $employees->pluck('id')->toArray();

        // Fetch roster assignments for the 7-day range
        $rosters = ShiftRoster::whereIn('employee_id', $employeeIds)
            ->whereBetween('roster_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        // Organize roster data: $rosterData[employee_id][date] = shift_id
        $rosterData = [];
        foreach ($rosters as $roster) {
            $dateStr = Carbon::parse($roster->roster_date)->format('Y-m-d');
            $rosterData[$roster->employee_id][$dateStr] = $roster->shift_id;
        }

        return view('admin.attendance.shift-roster.index', compact(
            'employees',
            'shifts',
            'rosterData',
            'startDate',
            'endDate',
            'prevWeekStart',
            'nextWeekStart',
            'weekLabel',
            'weekDays',
            'businessUnits',
            'locations',
            'costCenters',
            'departments'
        ));
    }

    public function updateSingle(Request $request)
    {
        $business_id = $this->getActiveBusinessId();
        $employeeId = $request->input('employee_id');
        $rosterDate = $request->input('roster_date');
        $shiftId = $request->input('shift_id');

        if (!empty($shiftId)) {
            ShiftRoster::updateOrCreate(
                [
                    'employee_id' => $employeeId,
                    'roster_date' => $rosterDate
                ],
                [
                    'business_id' => $business_id,
                    'shift_id' => $shiftId,
                    'assigned_by' => auth()->id() ?? 1,
                    'is_published' => true
                ]
            );
        } else {
            ShiftRoster::where('employee_id', $employeeId)
                ->where('roster_date', $rosterDate)
                ->delete();
        }

        return response()->json(['success' => true]);
    }

    public function clearEmployeeWeek(Request $request)
    {
        $employeeId = $request->input('employee_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        ShiftRoster::where('employee_id', $employeeId)
            ->whereBetween('roster_date', [$startDate, $endDate])
            ->delete();

        return response()->json(['success' => true]);
    }

    public function updateBulk(Request $request)
    {
        $business_id = $this->getActiveBusinessId();
        $rosters = $request->input('rosters', []);

        foreach ($rosters as $item) {
            if (!empty($item['shift_id'])) {
                ShiftRoster::updateOrCreate(
                    [
                        'employee_id' => $item['employee_id'],
                        'roster_date' => $item['roster_date']
                    ],
                    [
                        'business_id' => $business_id,
                        'shift_id' => $item['shift_id'],
                        'assigned_by' => auth()->id() ?? 1,
                        'is_published' => true
                    ]
                );
            } else {
                ShiftRoster::where('employee_id', $item['employee_id'])
                    ->where('roster_date', $item['roster_date'])
                    ->delete();
            }
        }

        return response()->json(['success' => true]);
    }

    public function autoGenerate(Request $request)
    {
        $business_id = $this->getActiveBusinessId();
        $startDateStr = $request->input('start_date', Carbon::now()->format('Y-m-d'));
        $scope = $request->input('scope', 'week'); // 'week' or 'month'

        if ($scope === 'month') {
            $startDate = Carbon::parse($startDateStr)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
        } else {
            $startDate = Carbon::parse($startDateStr)->startOfDay();
            $endDate = $startDate->copy()->addDays(6)->endOfDay();
        }

        $employees = Employee::where('business_id', $business_id)
            ->where(function($q) {
                $q->whereNull('status')->orWhereIn('status', ['Active', 'active', 'ACTIVE']);
            })
            ->get();

        $shifts = Shift::where('business_id', $business_id)->get();
        if ($shifts->isEmpty()) {
            $shifts = Shift::all();
        }

        $defaultShift = $shifts->where('is_default', 1)->first() ?? $shifts->first();

        if (!$defaultShift) {
            return response()->json(['success' => false, 'message' => 'No shifts available.'], 400);
        }

        foreach ($employees as $empIndex => $emp) {
            $assignedShift = $shifts[$empIndex % $shifts->count()] ?? $defaultShift;

            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                ShiftRoster::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'roster_date' => $d->format('Y-m-d')
                    ],
                    [
                        'business_id' => $business_id,
                        'shift_id' => $assignedShift->id,
                        'assigned_by' => auth()->id() ?? 1,
                        'is_published' => true
                    ]
                );
            }
        }

        return response()->json(['success' => true]);
    }

    public function downloadTemplate(Request $request)
    {
        return back()->with('info', 'Download Template feature will be available once the export class is generated.');
    }

    public function uploadExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);
        
        return back()->with('info', 'Upload feature will be available once the import class is generated.');
    }

    public function exportRoster(Request $request)
    {
        return back()->with('info', 'Export Roster feature will be available once the export class is generated.');
    }
}

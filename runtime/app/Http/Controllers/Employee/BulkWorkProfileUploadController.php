<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeWorkProfile;
use App\Models\EmployeePolicy;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\CostCenter;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Grade;
use App\Models\ShiftPolicy;
use App\Models\WeekOffPolicy;
use App\Models\OvertimePolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class BulkWorkProfileUploadController extends Controller
{
    /**
     * Display the Bulk Work Profile update page with filters and employee list.
     */
    public function index(Request $request)
    {
        $businessId = Auth::user()->active_business_id ?? 1;

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.businessUnit',
                'currentWorkProfile.location',
                'currentWorkProfile.costCenter',
                'currentWorkProfile.department',
                'currentWorkProfile.grade',
                'currentWorkProfile.designation',
                'currentWorkProfile.reportingManager',
                'workProfiles' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                },
                'policy.shiftPolicy',
                'policy.weekOffPolicy',
                'policies' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                }
            ]);

        // Filter: Business Unit
        if ($request->filled('business_unit_id')) {
            $buId = $request->business_unit_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($buId) {
                $q->where('business_unit_id', $buId);
            });
        }

        // Filter: Location
        if ($request->filled('location_id')) {
            $locId = $request->location_id;
            $query->where(function ($q) use ($locId) {
                $q->whereHas('currentWorkProfile', function ($w) use ($locId) {
                    $w->where('location_id', $locId);
                })->orWhereHas('workProfiles', function ($w) use ($locId) {
                    $w->where('location_id', $locId);
                });
            });
        }

        // Filter: Cost Center
        if ($request->filled('cost_center_id')) {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        // Filter: Department
        if ($request->filled('department_id')) {
            $deptId = $request->department_id;
            $query->where(function ($q) use ($deptId) {
                $q->whereHas('currentWorkProfile', function ($w) use ($deptId) {
                    $w->where('department_id', $deptId);
                })->orWhere('department', $deptId);
            });
        }

        // Filter: Employee Search / Search input
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        // Filter: "Only records without an active profile"
        if ($request->has('without_profile') && ($request->without_profile == '1' || $request->without_profile == 'true' || $request->without_profile == 'on')) {
            $query->where(function ($q) {
                $q->doesntHave('currentWorkProfile')
                  ->orWhereHas('currentWorkProfile', function ($wp) {
                      $wp->whereNull('location_id')
                         ->orWhereNull('department_id')
                         ->orWhereNull('designation_id');
                  });
            });
        }

        $employees = $query->paginate(15)->appends($request->query());

        // Master records for dropdown filters and row selects
        $businessUnits   = BusinessUnit::where('business_id', $businessId)->get();
        $locations       = Location::where('business_id', $businessId)->get();
        $costCenters     = CostCenter::where('business_id', $businessId)->get();
        $departments     = Department::where('business_id', $businessId)->get();
        $grades          = Grade::where('business_id', $businessId)->get();
        $designations    = Designation::where('business_id', $businessId)->get();
        $shiftPolicies   = ShiftPolicy::where('business_id', $businessId)->get();
        $weekOffPolicies = WeekOffPolicy::where('business_id', $businessId)->get();
        $allEmployees    = Employee::where('business_id', $businessId)->orderBy('first_name')->get();

        return view('admin.employee.bulk-upload-work-profile', compact(
            'employees',
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'grades',
            'designations',
            'shiftPolicies',
            'weekOffPolicies',
            'allEmployees'
        ));
    }

    /**
     * Update work profile and policy details for an individual employee on-screen.
     */
    public function update(Request $request)
    {
        $request->validate([
            'employee_id'        => 'required|exists:employees,id',
            'location_id'        => 'nullable|exists:locations,id',
            'cost_center_id'     => 'nullable|exists:cost_centers,id',
            'department_id'      => 'nullable|exists:departments,id',
            'grade_id'           => 'nullable|exists:grades,id',
            'designation_id'     => 'nullable|exists:designations,id',
            'shift_policy_id'    => 'nullable|exists:shift_policies,id',
            'week_off_policy_id' => 'nullable|exists:week_off_policies,id',
        ]);

        $businessId = Auth::user()->active_business_id ?? 1;
        $employee = Employee::where('id', $request->employee_id)
            ->where('business_id', $businessId)
            ->firstOrFail();

        DB::beginTransaction();
        try {
            // Find latest work profile of the employee
            $workProfile = EmployeeWorkProfile::where('employee_id', $employee->id)
                ->orderBy('effective_from', 'desc')
                ->first();

            $effectiveDate = $workProfile?->effective_from ?? Carbon::now()->startOfMonth()->format('Y-m-d');

            if ($workProfile) {
                $workProfile->update([
                    'location_id'    => $request->location_id ?: null,
                    'cost_center_id' => $request->cost_center_id ?: null,
                    'department_id'  => $request->department_id ?: null,
                    'grade_id'       => $request->grade_id ?: null,
                    'designation_id' => $request->designation_id ?: null,
                    'is_current'     => true,
                ]);
            } else {
                $workProfile = EmployeeWorkProfile::create([
                    'employee_id'    => $employee->id,
                    'effective_from' => $effectiveDate,
                    'location_id'    => $request->location_id ?: null,
                    'cost_center_id' => $request->cost_center_id ?: null,
                    'department_id'  => $request->department_id ?: null,
                    'grade_id'       => $request->grade_id ?: null,
                    'designation_id' => $request->designation_id ?: null,
                    'is_current'     => true,
                ]);
            }

            // Sync with designation and department in employees table
            if ($request->filled('designation_id')) {
                $desig = Designation::find($request->designation_id);
                if ($desig) {
                    $employee->update(['designation' => $desig->name]);
                }
            }
            if ($request->filled('department_id')) {
                $dept = Department::find($request->department_id);
                if ($dept) {
                    $employee->update(['department' => $dept->name]);
                }
            }

            // Update or create EmployeePolicy for shift and week-off policies
            $policy = EmployeePolicy::where('employee_id', $employee->id)
                ->where('is_current', true)
                ->first();

            if (!$policy) {
                $policy = EmployeePolicy::where('employee_id', $employee->id)
                    ->orderBy('effective_from', 'desc')
                    ->first();
            }

            if ($policy) {
                $policy->update([
                    'shift_policy_id'    => $request->shift_policy_id ?: null,
                    'week_off_policy_id' => $request->week_off_policy_id ?: null,
                    'is_current'         => true,
                ]);
            } else {
                EmployeePolicy::create([
                    'employee_id'        => $employee->id,
                    'business_id'        => $businessId,
                    'effective_from'     => $effectiveDate,
                    'shift_policy_id'    => $request->shift_policy_id ?: null,
                    'week_off_policy_id' => $request->week_off_policy_id ?: null,
                    'is_current'         => true,
                    'updated_by'         => auth()->id() ?? 1,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Work profile updated successfully for {$employee->first_name} {$employee->last_name}.",
                'data' => [
                    'employee_id'    => $employee->id,
                    'effective_from' => Carbon::parse($effectiveDate)->format('M-Y'),
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Inline work profile update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving work profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download either the blank Excel template or exported current data.
     */
    public function downloadTemplate(Request $request)
    {
        $businessId = Auth::user()->active_business_id ?? 1;

        // If user wants raw blank template
        if ($request->get('type') === 'blank') {
            $filePath = public_path('assets/admin_excel/employee_bulk/runtime_hrms_bulk_profile_import.xlsx');
            if (!file_exists($filePath)) {
                $filePath = public_path('assets/admin/admin_excel/datacapture/employee_bulk/runtime_hrms_bulk_profile_import.xlsx');
            }
            if (file_exists($filePath)) {
                return response()->download($filePath, 'runtime_hrms_bulk_profile_import.xlsx');
            }
        }

        // Export current data matching runtime_hrms_bulk_profile_import.xlsx columns
        $monthStr = $request->input('data_month', date('M'));
        $yearStr  = $request->input('data_year', date('Y'));

        try {
            $parsedDate = Carbon::parse("1 {$monthStr} {$yearStr}")->startOfMonth();
            $effectiveDateDefault = $parsedDate->format('Y-m-d');
        } catch (\Exception $e) {
            $effectiveDateDefault = Carbon::now()->startOfMonth()->format('Y-m-d');
        }

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.location',
                'currentWorkProfile.costCenter',
                'currentWorkProfile.department',
                'currentWorkProfile.grade',
                'currentWorkProfile.designation',
                'currentWorkProfile.reportingManager',
                'currentWorkProfile.hrManager',
                'currentWorkProfile.indirectManager',
                'workProfiles' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                },
                'policy.shiftPolicy',
                'policy.weekOffPolicy',
                'policy.overtimePolicy',
                'policies' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                }
            ]);

        if ($request->filled('location_id')) {
            $locId = $request->location_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        if ($request->filled('cost_center_id')) {
            $ccId = $request->cost_center_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($ccId) {
                $q->where('cost_center_id', $ccId);
            });
        }

        if ($request->filled('department_id')) {
            $deptId = $request->department_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        $employees = $query->orderBy('first_name')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Sheet1');

        // Headers matching runtime_hrms_bulk_profile_import.xlsx
        $headers = [
            'SN',
            'Code',
            'Employe Name',
            'Effective From',
            'Location',
            'Cost Center',
            'Department',
            'Grade',
            'Designation',
            'Reporting Manager',
            'HR Manager',
            'Indirect Manager',
            'Shift Policy',
            'Week Off Policy',
            'Overtime Policy'
        ];

        // Write Header row
        foreach ($headers as $colIdx => $hdr) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}1", $hdr);
            $sheet->getStyle("{$colLetter}1")->getFont()->setBold(true);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $rowNum = 2;
        $sn = 1;
        foreach ($employees as $emp) {
            $workProfile = $emp->currentWorkProfile ?? $emp->workProfiles->first();
            $policy = $emp->policy ?? $emp->policies->first();

            $effDate = $workProfile?->effective_from
                ? Carbon::parse($workProfile->effective_from)->format('Y-m-d')
                : $effectiveDateDefault;

            $sheet->setCellValue("A{$rowNum}", $sn++);
            $sheet->setCellValueExplicit("B{$rowNum}", (string)$emp->employee_code, DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowNum}", trim("{$emp->first_name} {$emp->last_name}"));
            $sheet->setCellValue("D{$rowNum}", $effDate);
            $sheet->setCellValue("E{$rowNum}", $workProfile?->location?->name ?? '');
            $sheet->setCellValue("F{$rowNum}", $workProfile?->costCenter?->name ?? '');
            $sheet->setCellValue("G{$rowNum}", $workProfile?->department?->name ?? '');
            $sheet->setCellValue("H{$rowNum}", $workProfile?->grade?->name ?? '');
            $sheet->setCellValue("I{$rowNum}", $workProfile?->designation?->name ?? '');
            $sheet->setCellValueExplicit("J{$rowNum}", (string)($workProfile?->reportingManager?->employee_code ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("K{$rowNum}", (string)($workProfile?->hrManager?->employee_code ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("L{$rowNum}", (string)($workProfile?->indirectManager?->employee_code ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue("M{$rowNum}", $policy?->shiftPolicy?->name ?? '');
            $sheet->setCellValue("N{$rowNum}", $policy?->weekOffPolicy?->name ?? '');
            $sheet->setCellValue("O{$rowNum}", $policy?->overtimePolicy?->name ?? 'Not Defined');

            $rowNum++;
        }

        // Final row marker matching sample file
        $sheet->setCellValue("A{$rowNum}", "-");

        $fileName = 'runtime_hrms_bulk_profile_import.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Upload and process Excel file for bulk work profile updates.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                function ($attribute, $value, $fail) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, ['xlsx', 'xls', 'csv'])) {
                        $fail('The file field must be a file of type: xlsx, xls, csv.');
                    }
                },
                'max:10240'
            ],
        ]);

        $businessId = Auth::user()->active_business_id ?? 1;

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to parse excel file: ' . $e->getMessage());
        }

        if (empty($rows)) {
            return redirect()->back()->with('error', 'The uploaded file is empty.');
        }

        $headerRow = array_shift($rows);

        // Normalize header row to find column letters
        $colMap = [];
        foreach ($headerRow as $colLetter => $val) {
            $normalized = trim(strtolower((string)$val));
            $colMap[$normalized] = $colLetter;
        }

        // Helper to find column matching any alias
        $findCol = function (array $aliases) use ($colMap) {
            foreach ($aliases as $alias) {
                if (isset($colMap[$alias])) {
                    return $colMap[$alias];
                }
            }
            return null;
        };

        $codeCol     = $findCol(['code', 'employee code', 'emp code', 'emp_code']);
        $effDateCol  = $findCol(['effective from', 'effective_from', 'effective date', 'date']);
        $locCol      = $findCol(['location', 'location name']);
        $ccCol       = $findCol(['cost center', 'cost_center']);
        $deptCol     = $findCol(['department', 'dept']);
        $gradeCol    = $findCol(['grade']);
        $desigCol    = $findCol(['designation', 'designation name']);
        $rmCol       = $findCol(['reporting manager', 'reporting manager code', 'reporting_manager_code', 'reporting manager emp code']);
        $hrmCol      = $findCol(['hr manager', 'hr manager code', 'hr_manager_code']);
        $imCol       = $findCol(['indirect manager', 'indirect manager code', 'indirect_manager_code']);
        $shiftCol    = $findCol(['shift policy', 'shift_policy']);
        $weekOffCol  = $findCol(['week off policy', 'week_off_policy']);
        $otCol       = $findCol(['overtime policy', 'overtime_policy']);

        if (!$codeCol) {
            return redirect()->back()->with('error', "Invalid template format: 'Code' column not found in row 1.");
        }

        // Preload master data for fast lookups
        $locations       = Location::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $costCenters     = CostCenter::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $departments     = Department::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $grades          = Grade::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $designations    = Designation::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $shiftPolicies   = ShiftPolicy::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $weekOffPolicies = WeekOffPolicy::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));
        $otPolicies      = OvertimePolicy::where('business_id', $businessId)->get()->keyBy(fn($i) => strtolower(trim($i->name)));

        $successCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $rowNum => $row) {
                $colA = trim((string)($row['A'] ?? ''));
                $empCode = trim((string)($row[$codeCol] ?? ''));

                // End of data marker
                if ($colA === '-' || $empCode === '-' || $empCode === '') {
                    continue;
                }

                $employee = Employee::where('business_id', $businessId)
                    ->where('employee_code', $empCode)
                    ->first();

                if (!$employee) {
                    $errors[] = "Row {$rowNum}: Employee with code '{$empCode}' was not found.";
                    continue;
                }

                // Determine effective from
                $effFromRaw = $effDateCol ? trim((string)($row[$effDateCol] ?? '')) : '';
                $effectiveDate = null;
                if (!empty($effFromRaw)) {
                    try {
                        if (is_numeric($effFromRaw)) {
                            // Excel serial date format
                            $effectiveDate = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($effFromRaw))->format('Y-m-d');
                        } else {
                            $effectiveDate = Carbon::parse($effFromRaw)->format('Y-m-d');
                        }
                    } catch (\Exception $e) {
                        $effectiveDate = null;
                    }
                }

                if (!$effectiveDate) {
                    $effectiveDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                }

                // Look up latest work profile
                $workProfile = EmployeeWorkProfile::where('employee_id', $employee->id)
                    ->orderBy('effective_from', 'desc')
                    ->first();

                $updateData = [];

                if ($locCol && !empty(trim((string)($row[$locCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$locCol]));
                    if (isset($locations[$val])) {
                        $updateData['location_id'] = $locations[$val]->id;
                    } else {
                        $errors[] = "Row {$rowNum}: Location '" . trim((string)$row[$locCol]) . "' not recognized.";
                    }
                }

                if ($ccCol && !empty(trim((string)($row[$ccCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$ccCol]));
                    if (isset($costCenters[$val])) {
                        $updateData['cost_center_id'] = $costCenters[$val]->id;
                    } else {
                        $errors[] = "Row {$rowNum}: Cost Center '" . trim((string)$row[$ccCol]) . "' not recognized.";
                    }
                }

                if ($deptCol && !empty(trim((string)($row[$deptCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$deptCol]));
                    if (isset($departments[$val])) {
                        $updateData['department_id'] = $departments[$val]->id;
                        $employee->update(['department' => $departments[$val]->name]);
                    } else {
                        $errors[] = "Row {$rowNum}: Department '" . trim((string)$row[$deptCol]) . "' not recognized.";
                    }
                }

                if ($gradeCol && !empty(trim((string)($row[$gradeCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$gradeCol]));
                    if (isset($grades[$val])) {
                        $updateData['grade_id'] = $grades[$val]->id;
                    } else {
                        $errors[] = "Row {$rowNum}: Grade '" . trim((string)$row[$gradeCol]) . "' not recognized.";
                    }
                }

                if ($desigCol && !empty(trim((string)($row[$desigCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$desigCol]));
                    if (isset($designations[$val])) {
                        $updateData['designation_id'] = $designations[$val]->id;
                        $employee->update(['designation' => $designations[$val]->name]);
                    } else {
                        $errors[] = "Row {$rowNum}: Designation '" . trim((string)$row[$desigCol]) . "' not recognized.";
                    }
                }

                // Manager lookups by code
                if ($rmCol && !empty(trim((string)($row[$rmCol] ?? '')))) {
                    $mCode = trim((string)$row[$rmCol]);
                    $mEmp = Employee::where('business_id', $businessId)->where('employee_code', $mCode)->first();
                    if ($mEmp) {
                        $updateData['reporting_manager_id'] = $mEmp->id;
                    }
                }

                if ($hrmCol && !empty(trim((string)($row[$hrmCol] ?? '')))) {
                    $mCode = trim((string)$row[$hrmCol]);
                    $mEmp = Employee::where('business_id', $businessId)->where('employee_code', $mCode)->first();
                    if ($mEmp) {
                        $updateData['hr_manager_id'] = $mEmp->id;
                    }
                }

                if ($imCol && !empty(trim((string)($row[$imCol] ?? '')))) {
                    $mCode = trim((string)$row[$imCol]);
                    $mEmp = Employee::where('business_id', $businessId)->where('employee_code', $mCode)->first();
                    if ($mEmp) {
                        $updateData['indirect_manager_id'] = $mEmp->id;
                    }
                }

                // If workProfile exists, update latest record (as instructed in prompt)
                if ($workProfile) {
                    $updateData['is_current'] = true;
                    if ($effDateCol && !empty(trim((string)($row[$effDateCol] ?? '')))) {
                        $updateData['effective_from'] = $effectiveDate;
                    }
                    $workProfile->update($updateData);
                } else {
                    $updateData['employee_id'] = $employee->id;
                    $updateData['effective_from'] = $effectiveDate;
                    $updateData['is_current'] = true;
                    EmployeeWorkProfile::create($updateData);
                }

                // Process policies: Shift, Week Off, Overtime
                $policyData = [];
                if ($shiftCol && !empty(trim((string)($row[$shiftCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$shiftCol]));
                    if (isset($shiftPolicies[$val])) {
                        $policyData['shift_policy_id'] = $shiftPolicies[$val]->id;
                    }
                }

                if ($weekOffCol && !empty(trim((string)($row[$weekOffCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$weekOffCol]));
                    if (isset($weekOffPolicies[$val])) {
                        $policyData['week_off_policy_id'] = $weekOffPolicies[$val]->id;
                    }
                }

                if ($otCol && !empty(trim((string)($row[$otCol] ?? '')))) {
                    $val = strtolower(trim((string)$row[$otCol]));
                    if (isset($otPolicies[$val])) {
                        $policyData['overtime_policy_id'] = $otPolicies[$val]->id;
                    }
                }

                if (!empty($policyData)) {
                    $policy = EmployeePolicy::where('employee_id', $employee->id)
                        ->where('is_current', true)
                        ->first();

                    if (!$policy) {
                        $policy = EmployeePolicy::where('employee_id', $employee->id)
                            ->orderBy('effective_from', 'desc')
                            ->first();
                    }

                    if ($policy) {
                        $policy->update($policyData);
                    } else {
                        $policyData['employee_id'] = $employee->id;
                        $policyData['business_id'] = $businessId;
                        $policyData['effective_from'] = $effectiveDate;
                        $policyData['is_current'] = true;
                        $policyData['updated_by'] = auth()->id() ?? 1;
                        EmployeePolicy::create($policyData);
                    }
                }

                $successCount++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk work profile import error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }

        if (!empty($errors)) {
            return redirect()->back()
                ->with('warning', "Successfully updated work profiles for {$successCount} employees with " . count($errors) . " warnings.")
                ->with('import_errors', $errors);
        }

        return redirect()->back()->with('success', "Work profiles updated successfully for {$successCount} employees.");
    }

    /**
     * Bulk Revision: Apply mass revisions when organizational changes impact multiple employees.
     * "Revision will not be added if it exist for the selected month & year.
     * Profile from latest revision will be copied to the newly created revision."
     */
    public function addBulkRevision(Request $request)
    {
        $request->validate([
            'effective_month' => 'required|string',
            'effective_year'  => 'required|integer',
            'location_id'     => 'nullable',
            'department_id'   => 'nullable',
        ]);

        $businessId = Auth::user()->active_business_id ?? 1;

        $monthStr = strtoupper($request->effective_month);
        $yearInt  = intval($request->effective_year);

        try {
            $parsedDate = Carbon::parse("1 {$monthStr} {$yearInt}")->startOfMonth();
            $targetEffectiveDate = $parsedDate->format('Y-m-d');
            $targetMonth = $parsedDate->month;
            $targetYear  = $parsedDate->year;
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Invalid month and year specified.');
        }

        // Query employees in the active business
        $query = Employee::where('business_id', $businessId)->where('status', 'Active');

        if ($request->filled('location_id')) {
            $locId = $request->location_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($locId) {
                $q->where('location_id', $locId);
            });
        }

        if ($request->filled('department_id')) {
            $deptId = $request->department_id;
            $query->whereHas('currentWorkProfile', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        $employees = $query->get();

        if ($employees->isEmpty()) {
            return redirect()->back()->with('warning', 'No active employees found matching the selected location/department filters.');
        }

        $createdCount = 0;
        $skippedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($employees as $emp) {
                // Check if a work profile revision ALREADY exists for this employee in the target month & year
                $exists = EmployeeWorkProfile::where('employee_id', $emp->id)
                    ->whereYear('effective_from', $targetYear)
                    ->whereMonth('effective_from', $targetMonth)
                    ->exists();

                if ($exists) {
                    $skippedCount++;
                    continue;
                }

                // Fetch latest work profile to copy from
                $latest = EmployeeWorkProfile::where('employee_id', $emp->id)
                    ->orderBy('effective_from', 'desc')
                    ->first();

                if ($latest) {
                    // Mark previous records as not current if target date is newer or equal
                    if ($targetEffectiveDate >= $latest->effective_from) {
                        EmployeeWorkProfile::where('employee_id', $emp->id)->update(['is_current' => false]);
                        $isCurrent = true;
                    } else {
                        $isCurrent = false;
                    }

                    // Copy all work profile attributes to newly created revision
                    EmployeeWorkProfile::create([
                        'employee_id'          => $emp->id,
                        'business_unit_id'     => $latest->business_unit_id,
                        'location_id'          => $latest->location_id,
                        'cost_center_id'       => $latest->cost_center_id,
                        'department_id'        => $latest->department_id,
                        'designation_id'       => $latest->designation_id,
                        'grade_id'             => $latest->grade_id,
                        'reporting_manager_id' => $latest->reporting_manager_id,
                        'general_manager_id'   => $latest->general_manager_id,
                        'hr_manager_id'        => $latest->hr_manager_id,
                        'indirect_manager_id'  => $latest->indirect_manager_id,
                        'effective_from'       => $targetEffectiveDate,
                        'is_current'           => $isCurrent,
                    ]);

                    $createdCount++;
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk revision creation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to add bulk revision: ' . $e->getMessage());
        }

        $msg = "Bulk revision for {$monthStr} {$yearInt} added successfully for {$createdCount} employees.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} employees already had a revision for this period and were skipped).";
        }

        return redirect()->back()->with('success', $msg);
    }
}

<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\BusinessUnit;
use App\Models\Location;
use App\Models\CostCenter;
use App\Models\Department;
use App\Models\SalaryDeduction;
use App\Models\EmployeeSalaryDeduction;
use App\Models\EmployeeSalaryRevision;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BulkDeductionUploadController extends Controller
{
    public function index(Request $request)
    {
        $businessId = Auth::user()->active_business_id ?? 1;

        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.designation',
                'currentWorkProfile.department',
                'currentWorkProfile.location',
                'currentWorkProfile.businessUnit',
                'salaryDeductions',
                'salaryRevisions' => function ($q) {
                    $q->orderBy('effective_from', 'desc');
                }
            ]);

        // Filter: Business Unit
        if ($request->filled('business_unit_id')) {
            $query->whereHas('currentWorkProfile', function ($q) use ($request) {
                $q->where('business_unit_id', $request->business_unit_id);
            });
        }

        // Filter: Location
        if ($request->filled('location_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('location_id', $request->location_id)
                  ->orWhereHas('currentWorkProfile', function ($w) use ($request) {
                      $w->where('location_id', $request->location_id);
                  });
            });
        }

        // Filter: Cost Center
        if ($request->filled('cost_center_id')) {
            $query->whereHas('currentWorkProfile', function ($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }

        // Filter: Department
        if ($request->filled('department_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('department_id', $request->department_id)
                  ->orWhereHas('currentWorkProfile', function ($w) use ($request) {
                      $w->where('department_id', $request->department_id);
                  });
            });
        }

        // Filter: Employee
        if ($request->filled('employee_id')) {
            $query->where('id', $request->employee_id);
        }

        // Filter: Search query
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->paginate(15)->appends($request->query());

        $businessUnits = BusinessUnit::where('business_id', $businessId)->get();
        $locations = Location::where('business_id', $businessId)->get();
        $costCenters = CostCenter::where('business_id', $businessId)->get();
        $departments = Department::where('business_id', $businessId)->get();
        $allEmployees = Employee::where('business_id', $businessId)->orderBy('first_name')->get();

        // Get fixed deduction components for this business
        $fixedDeductions = SalaryDeduction::where('business_id', $businessId)
            ->where('deduction_type', 'Fixed')
            ->where('active', true)
            ->get();

        // If no fixed deductions exist yet, fetch any active deductions
        if ($fixedDeductions->isEmpty()) {
            $fixedDeductions = SalaryDeduction::where('business_id', $businessId)
                ->where('active', true)
                ->get();
        }

        return view('admin.employee.bulk-upload-deductions', compact(
            'employees',
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'allEmployees',
            'fixedDeductions'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'deductions' => 'nullable|array',
            'effective_from' => 'nullable|date',
        ]);

        $businessId = Auth::user()->active_business_id ?? 1;
        $employee = Employee::findOrFail($request->employee_id);

        $effectiveFrom = $request->filled('effective_from')
            ? Carbon::parse($request->effective_from)->format('Y-m-d')
            : Carbon::now()->startOfMonth()->format('Y-m-d');

        DB::beginTransaction();
        try {
            $deductionsInput = $request->input('deductions', []);
            $customDeductionsMap = [];

            foreach ($deductionsInput as $deductionId => $amount) {
                $amountVal = is_numeric($amount) ? floatval($amount) : 0.00;
                $deductionComp = SalaryDeduction::find($deductionId);
                $componentName = $deductionComp ? $deductionComp->name : "Deduction #{$deductionId}";

                EmployeeSalaryDeduction::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'salary_deduction_id' => $deductionId,
                    ],
                    [
                        'business_id' => $businessId,
                        'deduction_component' => $componentName,
                        'amount' => $amountVal,
                        'effective_from' => $effectiveFrom,
                    ]
                );

                $customDeductionsMap["deduction_{$deductionId}"] = $amountVal;
            }

            // Sync with employee salary revision in real time
            $latestRevision = $employee->salaryRevisions()->latest('effective_from')->first();
            if ($latestRevision) {
                $customComps = is_array($latestRevision->custom_components)
                    ? $latestRevision->custom_components
                    : (json_decode($latestRevision->custom_components, true) ?? []);

                $mergedCustom = array_merge($customComps, $customDeductionsMap);
                $latestRevision->update([
                    'custom_components' => $mergedCustom,
                    'updated_at' => Carbon::now(),
                ]);
            } else {
                $employee->salaryRevisions()->create([
                    'effective_from' => $effectiveFrom,
                    'basic_salary' => 0,
                    'hra' => 0,
                    'allowances' => [],
                    'gross_salary' => 0,
                    'net_salary' => 0,
                    'ctc' => 0,
                    'custom_components' => $customDeductionsMap,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Salary deductions updated successfully for {$employee->first_name} {$employee->last_name}.",
                'last_updated' => Carbon::parse($effectiveFrom)->format('M-Y'),
                'data' => [
                    'employee_id' => $employee->id,
                    'deductions' => $deductionsInput,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk deduction update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving deduction: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadTemplate(Request $request)
    {
        $businessId = Auth::user()->active_business_id ?? 1;

        // Effective date from modal: Month & Year
        $monthStr = $request->input('data_month', date('M'));
        $yearStr = $request->input('data_year', date('Y'));

        try {
            $parsedDate = Carbon::parse("1 {$monthStr} {$yearStr}")->startOfMonth();
            $effectiveFrom = $parsedDate->format('Y-m-d');
        } catch (\Exception $e) {
            $effectiveFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        }

        // Query matching employees
        $query = Employee::where('business_id', $businessId)
            ->with([
                'currentWorkProfile.designation',
                'currentWorkProfile.department',
                'salaryDeductions'
            ]);

        if ($request->filled('location_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('location_id', $request->location_id)
                  ->orWhereHas('currentWorkProfile', function ($w) use ($request) {
                      $w->where('location_id', $request->location_id);
                  });
            });
        }

        if ($request->filled('cost_center_id')) {
            $query->whereHas('currentWorkProfile', function ($q) use ($request) {
                $q->where('cost_center_id', $request->cost_center_id);
            });
        }

        if ($request->filled('department_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('department_id', $request->department_id)
                  ->orWhereHas('currentWorkProfile', function ($w) use ($request) {
                      $w->where('department_id', $request->department_id);
                  });
            });
        }

        $employees = $query->orderBy('first_name')->get();

        // Get fixed deduction components
        $fixedDeductions = SalaryDeduction::where('business_id', $businessId)
            ->where('deduction_type', 'Fixed')
            ->where('active', true)
            ->get();

        if ($fixedDeductions->isEmpty()) {
            $fixedDeductions = SalaryDeduction::where('business_id', $businessId)
                ->where('active', true)
                ->get();
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Sheet1');

        // Headers matching Bulk_Deduction_Import.xlsx
        $headers = ['SN', 'Code', 'Employe Name', 'Designation', 'Effective From'];
        foreach ($fixedDeductions as $ded) {
            $headers[] = $ded->name;
        }

        // Write headers at row 1
        $colIndex = 1;
        foreach ($headers as $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->setCellValue("{$colLetter}1", $header);
            $sheet->getStyle("{$colLetter}1")->getFont()->setBold(true);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            $colIndex++;
        }

        $rowIndex = 2;
        $sn = 1;
        foreach ($employees as $emp) {
            $designation = $emp->currentWorkProfile?->designation?->name ?? '';
            $sheet->setCellValue("A{$rowIndex}", $sn++);
            $sheet->setCellValueExplicit("B{$rowIndex}", $emp->employee_code, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue("C{$rowIndex}", trim("{$emp->first_name} {$emp->last_name}"));
            $sheet->setCellValue("D{$rowIndex}", $designation);
            $sheet->setCellValue("E{$rowIndex}", $effectiveFrom);

            $dCol = 6;
            foreach ($fixedDeductions as $ded) {
                $dColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($dCol);
                $empDeduction = $emp->salaryDeductions->firstWhere('salary_deduction_id', $ded->id);
                $amount = $empDeduction ? $empDeduction->amount : 0.00;
                $sheet->setCellValue("{$dColLetter}{$rowIndex}", $amount);
                $dCol++;
            }
            $rowIndex++;
        }

        // Info footer matching Bulk_Deduction_Import.xlsx structure
        $sheet->setCellValue("A{$rowIndex}", "-");
        $rowIndex += 2;
        $sheet->setCellValue("B{$rowIndex}", "Salary Components");
        $sheet->getStyle("B{$rowIndex}")->getFont()->setBold(true);
        $rowIndex++;
        $sheet->setCellValue("B{$rowIndex}", "Name");
        $sheet->setCellValue("C{$rowIndex}", "Alias");
        $sheet->getStyle("B{$rowIndex}:C{$rowIndex}")->getFont()->setBold(true);
        $rowIndex++;

        foreach ($fixedDeductions as $ded) {
            $sheet->setCellValue("B{$rowIndex}", $ded->name);
            $sheet->setCellValue("C{$rowIndex}", $ded->short_name ?: $ded->name);
            $rowIndex++;
        }

        $fileName = 'Bulk_Deduction_Import.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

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
            return redirect()->back()->with('error', 'Unable to read the uploaded excel file: ' . $e->getMessage());
        }

        if (empty($rows)) {
            return redirect()->back()->with('error', 'The uploaded file is empty.');
        }

        $headerRow = array_shift($rows);
        $codeCol = null;
        $effectiveCol = null;
        $deductionCols = []; // colKey => SalaryDeduction model

        // Load all fixed deductions for this business
        $availableDeductions = SalaryDeduction::where('business_id', $businessId)->get();

        foreach ($headerRow as $colKey => $headerName) {
            $headerClean = trim(strtolower((string)$headerName));
            if (in_array($headerClean, ['code', 'employee code', 'emp code', 'emp_code'])) {
                $codeCol = $colKey;
            } elseif (in_array($headerClean, ['effective from', 'effective_from', 'date'])) {
                $effectiveCol = $colKey;
            } else {
                // Check if matches deduction name or short name
                foreach ($availableDeductions as $ded) {
                    if (
                        strtolower(trim($ded->name)) === $headerClean ||
                        strtolower(trim($ded->short_name)) === $headerClean ||
                        $headerClean === 'deduction'
                    ) {
                        $deductionCols[$colKey] = $ded;
                        break;
                    }
                }
            }
        }

        if (!$codeCol) {
            return redirect()->back()->with('error', "Invalid template format: 'Code' column not found in row 1.");
        }

        // If no deduction column specifically mapped, default to the first fixed deduction if present
        if (empty($deductionCols) && $availableDeductions->isNotEmpty()) {
            // Check any columns after E
            foreach ($headerRow as $colKey => $hName) {
                if (!in_array($colKey, ['A', 'B', 'C', 'D', 'E']) && !empty(trim((string)$hName))) {
                    $deductionCols[$colKey] = $availableDeductions->first();
                }
            }
        }

        $successCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $rowNum => $row) {
                $colA = trim((string)($row['A'] ?? ''));
                $empCode = trim((string)($row[$codeCol] ?? ''));

                // Stop if reached separator "-" or info section or table end
                if ($colA === '-' || $empCode === '-' || stripos($empCode, 'Salary Components') !== false || strtolower($empCode) === 'name') {
                    break;
                }

                if ($empCode === '') {
                    continue;
                }

                $employee = Employee::where('business_id', $businessId)
                    ->where('employee_code', $empCode)
                    ->first();

                if (!$employee) {
                    $errors[] = "Row {$rowNum}: Employee code '{$empCode}' not found.";
                    continue;
                }

                $effectiveFromRaw = $effectiveCol ? trim((string)($row[$effectiveCol] ?? '')) : '';
                try {
                    $effectiveFrom = !empty($effectiveFromRaw)
                        ? Carbon::parse($effectiveFromRaw)->format('Y-m-d')
                        : Carbon::now()->startOfMonth()->format('Y-m-d');
                } catch (\Exception $e) {
                    $effectiveFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                }

                $customDeductionsMap = [];

                foreach ($deductionCols as $colKey => $dedComp) {
                    $valRaw = trim((string)($row[$colKey] ?? '0'));
                    $amount = is_numeric($valRaw) ? floatval($valRaw) : 0.00;

                    EmployeeSalaryDeduction::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'salary_deduction_id' => $dedComp->id,
                        ],
                        [
                            'business_id' => $businessId,
                            'deduction_component' => $dedComp->name,
                            'amount' => $amount,
                            'effective_from' => $effectiveFrom,
                        ]
                    );

                    $customDeductionsMap["deduction_{$dedComp->id}"] = $amount;
                }

                // Sync with EmployeeSalaryRevision in real time
                $latestRevision = $employee->salaryRevisions()->latest('effective_from')->first();
                if ($latestRevision) {
                    $customComps = is_array($latestRevision->custom_components)
                        ? $latestRevision->custom_components
                        : (json_decode($latestRevision->custom_components, true) ?? []);

                    $latestRevision->update([
                        'custom_components' => array_merge($customComps, $customDeductionsMap),
                        'updated_at' => Carbon::now(),
                    ]);
                } else {
                    $employee->salaryRevisions()->create([
                        'effective_from' => $effectiveFrom,
                        'basic_salary' => 0,
                        'hra' => 0,
                        'allowances' => [],
                        'gross_salary' => 0,
                        'net_salary' => 0,
                        'ctc' => 0,
                        'custom_components' => $customDeductionsMap,
                    ]);
                }

                $successCount++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Salary deduction import exception: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }

        if (!empty($errors)) {
            return redirect()->back()
                ->with('warning', "Successfully updated deductions for {$successCount} employees with " . count($errors) . " warnings.")
                ->with('import_errors', $errors);
        }

        return redirect()->back()->with('success', "All salary deductions have been updated successfully for {$successCount} employees.");
    }
}

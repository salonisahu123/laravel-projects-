<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class BulkUploadController extends Controller
{
    public function index()
    {
        $businessId = Auth::user()->active_business_id;

        $businessUnits = \App\Models\BusinessUnit::where('business_id', $businessId)->get();
        $locations = \App\Models\Location::where('business_id', $businessId)->get();
        $costCenters = \App\Models\CostCenter::where('business_id', $businessId)->get();
        $departments = \App\Models\Department::where('business_id', $businessId)->get();
        $designations = \App\Models\Designation::where('business_id', $businessId)->get();
        $shiftPolicies = \App\Models\ShiftPolicy::where('business_id', $businessId)->get();
        $weekOffPolicies = \App\Models\WeekOffPolicy::where('business_id', $businessId)->get();

        return view('admin.employee.bulk-upload', compact(
            'businessUnits',
            'locations',
            'costCenters',
            'departments',
            'designations',
            'shiftPolicies',
            'weekOffPolicies'
        ));
    }

    public function downloadTemplate()
    {
        $filePath = public_path('assets/admin_excel/employee_bulk/runtime_hrms_employee_import.xlsx');
        if (file_exists($filePath)) {
            return Response::download($filePath, 'runtime_hrms_employee_import.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }
        return redirect()->back()->with('error', 'Template file not found.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls|max:2048',
        ]);

        $file = $request->file('file');
        
        $import = new \App\Imports\EmployeeImport();
        \Maatwebsite\Excel\Facades\Excel::import($import, $file);
        
        $rows = $import->data;
        if (!$rows || $rows->isEmpty()) {
            return redirect()->back()->with('error', 'The uploaded file is empty or invalid.');
        }

        $businessId = Auth::user()->active_business_id;

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $index => $row) {
                // Ensure array format
                $row = $row->toArray();
                
                $email = trim($row['officeemail'] ?? $row['personalemail'] ?? $row['email'] ?? '');
                $employeeCode = trim($row['code'] ?? $row['employee_code'] ?? '');
                $firstName = trim($row['fname'] ?? $row['first_name'] ?? '');
                $lastName = trim($row['lname'] ?? $row['last_name'] ?? '');
                $middleName = trim($row['mname'] ?? '');
                $phone = trim($row['phonemobile'] ?? $row['phone'] ?? '');
                $gender = trim($row['gender'] ?? '');
                
                if (empty($email) || empty($employeeCode) || empty($firstName)) {
                    if (empty(array_filter($row))) continue;
                    $errorCount++;
                    $errors[] = "Row " . ($index + 2) . ": Missing required fields (Email, Employee Code, or First Name).";
                    continue;
                }

                // Parse dates
                $doj = null;
                if (!empty($row['doj'])) {
                    $doj = is_numeric($row['doj']) ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['doj'])->format('Y-m-d') : date('Y-m-d', strtotime($row['doj']));
                }
                $dob = null;
                if (!empty($row['dob'])) {
                    $dob = is_numeric($row['dob']) ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['dob'])->format('Y-m-d') : date('Y-m-d', strtotime($row['dob']));
                }

                // Handle Master Data Creation if checked
                $buId = null; $locId = null; $ccId = null; $deptId = null; $desigId = null; $spId = null; $wopId = null;
                
                if (!empty($row['business_unit'])) {
                    $bu = \App\Models\BusinessUnit::firstOrCreate(['business_id' => $businessId, 'unit_name' => trim($row['business_unit'])]);
                    $buId = $bu->id;
                }
                if (!empty($row['location'])) {
                    $loc = \App\Models\Location::firstOrCreate(['business_id' => $businessId, 'name' => trim($row['location'])]);
                    $locId = $loc->id;
                }
                if (!empty($row['costcenter'])) {
                    $cc = \App\Models\CostCenter::firstOrCreate(['business_id' => $businessId, 'name' => trim($row['costcenter'])]);
                    $ccId = $cc->id;
                }
                if (!empty($row['department'])) {
                    $dept = \App\Models\Department::firstOrCreate(['business_id' => $businessId, 'name' => trim($row['department'])]);
                    $deptId = $dept->id;
                }
                if (!empty($row['designation'])) {
                    $desig = \App\Models\Designation::firstOrCreate(['business_id' => $businessId, 'name' => trim($row['designation'])]);
                    $desigId = $desig->id;
                }
                if (!empty($row['shiftpolicy'])) {
                    $sp = \App\Models\ShiftPolicy::firstOrCreate(['business_id' => $businessId, 'name' => trim($row['shiftpolicy'])]);
                    $spId = $sp->id;
                }
                if (!empty($row['weekoffpolicy'])) {
                    $wop = \App\Models\WeekOffPolicy::firstOrCreate(['business_id' => $businessId, 'name' => trim($row['weekoffpolicy'])]);
                    $wopId = $wop->id;
                }

                $user = User::where('email', $email)->first();
                if (!$user) {
                    $user = User::create([
                        'name' => trim($firstName . ' ' . $lastName),
                        'email' => $email,
                        'password' => Hash::make('password123'),
                        'active_business_id' => $businessId
                    ]);
                }

                $employee = Employee::where('employee_code', $employeeCode)
                    ->where('business_id', $businessId)
                    ->first();

                if (!$employee) {
                    $employee = Employee::create([
                        'user_id' => $user->id,
                        'business_id' => $businessId,
                        'first_name' => $firstName,
                        'middle_name' => $middleName,
                        'last_name' => $lastName,
                        'email' => $email,
                        'employee_code' => $employeeCode,
                        'phone' => $phone,
                        'gender' => $gender,
                        'joining_date' => $doj,
                        'dob' => $dob,
                        'department' => trim($row['department'] ?? null),
                        'designation' => trim($row['designation'] ?? null),
                        'created_by' => Auth::id(),
                    ]);
                    
                    \App\Models\EmployeeProfile::firstOrCreate(
                        ['employee_id' => $employee->id],
                        [
                            'biometric_code' => $employeeCode,
                            'dob' => $dob,
                            'gender' => $gender,
                        ]
                    );

                    \App\Models\EmployeeWorkProfile::create([
                        'employee_id' => $employee->id,
                        'business_unit_id' => $buId,
                        'location_id' => $locId,
                        'department_id' => $deptId,
                        'designation_id' => $desigId,
                        'cost_center_id' => $ccId,
                    ]);

                    if ($spId || $wopId) {
                        \App\Models\EmployeePolicyAssignment::create([
                            'employee_id' => $employee->id,
                            'shift_policy_id' => $spId,
                            'week_off_policy_id' => $wopId,
                            'effective_date' => $doj ?? date('Y-m-d')
                        ]);
                    }

                    $successCount++;
                } else {
                    $errorCount++;
                    $errors[] = "Row " . ($index + 2) . ": Employee code '$employeeCode' already exists.";
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk upload failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred during upload. No data was saved. Error: ' . $e->getMessage());
        }

        if ($errorCount > 0 && $successCount == 0) {
            return redirect()->back()->with('error', "Upload failed. Found $errorCount errors.")->with('import_errors', $errors);
        } elseif ($errorCount > 0) {
            return redirect()->back()->with('warning', "Successfully imported $successCount employees. Found $errorCount errors.")->with('import_errors', $errors);
        }

        return redirect()->back()->with('success', "Successfully imported $successCount employees.");
    }
}

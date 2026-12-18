<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\User;
use App\Models\Employee;
use App\Models\EmployeeProfile;
use App\Models\EmployeeWorkProfile;
use App\Models\EmployeePolicy;
use App\Models\EmployeeSalaryRevision;
use App\Models\Location;
use App\Models\Department;
use App\Models\CostCenter;
use App\Models\Designation;
use App\Models\Grade;
use App\Models\BusinessUnit;
use App\Models\ShiftPolicy;
use App\Models\WeekOffPolicy;
use App\Models\SalaryStructure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class IndoreWorkshopEmployeeSeeder extends Seeder
{
    public function run()
    {
        $filePath = base_path('Indore Ws.xlsx');
        if (!file_exists($filePath)) {
            $this->command->error("Indore Ws.xlsx not found at: {$filePath}");
            return;
        }

        $adminUserId = 1;
        $businessId = 1;
        $business = Business::find($businessId);
        if (!$business) {
            $this->command->error("Business ID 1 not found!");
            return;
        }

        $buWs = BusinessUnit::where('business_id', $businessId)->where('unit_name', 'like', '%Service%')->first()
            ?? BusinessUnit::where('business_id', $businessId)->first();

        $shiftPolicyWs = ShiftPolicy::where('business_id', $businessId)->where('name', 'like', '%Workshop%')->first()
            ?? ShiftPolicy::where('business_id', $businessId)->first();

        $weekOffPolicy = WeekOffPolicy::where('business_id', $businessId)->first();
        $structure = SalaryStructure::where('business_id', $businessId)->first();

        $gradeOnroll = Grade::where('business_id', $businessId)->where('name', 'ONROLL')->first();
        $gradeOffroll = Grade::where('business_id', $businessId)->where('name', 'OFFROLL')->first();

        $spreadsheet = IOFactory::load($filePath);
        $rows = $spreadsheet->getActiveSheet()->toArray();
        array_shift($rows);

        $existingEmpCodes = Employee::where('business_id', $businessId)->pluck('employee_code')->toArray();
        $seenCodes = array_flip($existingEmpCodes);

        $importedCount = 0;
        $newCodeCounter = 1;

        $parseDate = function ($raw) {
            if (empty($raw)) return null;
            $raw = trim($raw);
            if ($raw === '' || $raw === '-' || $raw === '0') return null;

            try {
                if (preg_match('/^(\d{1,2})\/([A-Za-z]{3})\/(\d{2})$/', $raw, $m)) {
                    $year = 2000 + intval($m[3]);
                    return Carbon::createFromFormat('d/M/Y', "{$m[1]}/{$m[2]}/{$year}")->format('Y-m-d');
                }
                if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $raw, $m)) {
                    if (intval($m[1]) > 12) {
                        return Carbon::createFromFormat('d/m/Y', $raw)->format('Y-m-d');
                    } elseif (intval($m[2]) > 12) {
                        return Carbon::createFromFormat('m/d/Y', $raw)->format('Y-m-d');
                    } else {
                        return Carbon::createFromFormat('d/m/Y', $raw)->format('Y-m-d');
                    }
                }
                if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $raw, $m)) {
                    return Carbon::createFromFormat('d-m-Y', $raw)->format('Y-m-d');
                }
                return Carbon::parse($raw)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        };

        $deduceGender = function ($name, $desig) {
            $n = strtoupper($name . ' ' . $desig);
            $femaleKeywords = ['BAI', 'LADY', 'PREETI', 'SUSHILA', 'POOJA', 'SEEMA', 'NIRANJAN', 'PRIYA', 'ISHIKA', 'NEHA', 'SHWETA', 'KAVITA', 'SIMRAN', 'DOLLY', 'AASHA', 'PURVA', 'NASEEM', 'BAMLESHWARY', 'MANISHA', 'SWEEPER', 'KRISHNA'];
            foreach ($femaleKeywords as $kw) {
                if (str_contains($n, $kw)) return 'Female';
            }
            return 'Male';
        };

        DB::beginTransaction();

        try {
            foreach ($rows as $r) {
                if (empty($r[1]) && empty($r[2])) continue;

                $rawCode = trim($r[1] ?? '');
                $fullName = trim($r[2] ?? '');
                $rawDoj = trim($r[3] ?? '');
                $rawDob = trim($r[4] ?? '');
                $locStr = trim($r[5] ?? '');
                $ccStr = trim($r[6] ?? '');
                $deptStr = trim($r[7] ?? '');
                $desigStr = trim($r[8] ?? '');
                $salary = floatval(str_replace(',', '', trim($r[9] ?? '0')));

                $code = $rawCode;
                if (strtoupper($code) === 'NEW' || empty($code)) {
                    $code = 'WS-NEW' . str_pad($newCodeCounter++, 3, '0', STR_PAD_LEFT);
                }

                $finalCode = $code;
                $counter = 2;
                while (isset($seenCodes[$finalCode])) {
                    $finalCode = $code . '-' . $counter;
                    $counter++;
                }
                $seenCodes[$finalCode] = true;

                $nameParts = preg_split('/\s+/', $fullName);
                $firstName = $nameParts[0] ?? 'Employee';
                $lastName = count($nameParts) > 1 ? end($nameParts) : null;
                $middleName = count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : null;

                $doj = $parseDate($rawDoj) ?? now()->subMonths(6)->format('Y-m-d');
                $dob = $parseDate($rawDob);
                $gender = $deduceGender($fullName, $desigStr);

                $isOffroll = str_contains(strtoupper($locStr), 'OFFROLL') || str_contains(strtoupper($ccStr), 'OFFROLL');
                $grade = $isOffroll ? $gradeOffroll : $gradeOnroll;

                $loc = Location::where('business_id', $businessId)->where('name', $locStr)->first()
                    ?? Location::where('business_id', $businessId)->where('name', 'Indore - Workshop')->first()
                    ?? Location::where('business_id', $businessId)->first();

                $cc = CostCenter::where('business_id', $businessId)->where('name', $ccStr)->first()
                    ?? CostCenter::where('business_id', $businessId)->where('name', $locStr)->first()
                    ?? CostCenter::where('business_id', $businessId)->where('name', 'Workshop / Service CC')->first()
                    ?? CostCenter::where('business_id', $businessId)->first();

                $dept = Department::where('business_id', $businessId)->where('name', $deptStr)->first()
                    ?? Department::where('business_id', $businessId)->where('name', 'Service / Workshop')->first();

                $desig = Designation::where('business_id', $businessId)->where('name', $desigStr)->first()
                    ?? Designation::where('business_id', $businessId)->where('name', 'Technician / Mechanic')->first();

                $cleanEmailPrefix = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $firstName . '.' . $finalCode));
                $email = $cleanEmailPrefix . '@somyavehicles.com';
                $userCounter = 1;
                while (User::where('email', $email)->exists()) {
                    $email = $cleanEmailPrefix . ($userCounter++) . '@somyavehicles.com';
                }

                $user = User::create([
                    'name' => $fullName,
                    'email' => $email,
                    'password' => Hash::make('Somya@123'),
                    'active_business_id' => $businessId,
                ]);

                $confDate = Carbon::parse($doj)->addDays(90)->format('Y-m-d');

                $emp = Employee::create([
                    'user_id' => $user->id,
                    'business_id' => $businessId,
                    'business_code' => $business->business_code ?? 'SVM',
                    'employee_code' => $finalCode,
                    'first_name' => $firstName,
                    'middle_name' => $middleName,
                    'last_name' => $lastName,
                    'gender' => $gender,
                    'dob' => $dob,
                    'email' => $email,
                    'joining_date' => $doj,
                    'confirmation_date' => $confDate,
                    'probation_days' => 90,
                    'is_confirmed' => 0,
                    'designation' => $desigStr ?: ($desig?->name ?? 'Technician'),
                    'department' => $deptStr ?: ($dept?->name ?? 'Workshop'),
                    'salary' => $salary,
                    'status' => 'active',
                    'auth_id' => $adminUserId,
                    'created_by' => $adminUserId,
                ]);

                EmployeeProfile::create([
                    'employee_id' => $emp->id,
                    'dob' => $dob,
                    'gender' => $gender,
                    'joining_date' => $doj,
                    'confirmation_date' => $confDate,
                    'biometric_code' => $rawCode ?: $finalCode,
                ]);

                EmployeeWorkProfile::create([
                    'employee_id' => $emp->id,
                    'business_unit_id' => $buWs?->id,
                    'location_id' => $loc?->id,
                    'cost_center_id' => $cc?->id,
                    'department_id' => $dept?->id,
                    'designation_id' => $desig?->id,
                    'grade_id' => $grade?->id,
                    'is_current' => 1,
                    'effective_from' => $doj,
                ]);

                EmployeePolicy::create([
                    'business_id' => $businessId,
                    'employee_id' => $emp->id,
                    'shift_policy_id' => $shiftPolicyWs?->id,
                    'week_off_policy_id' => $weekOffPolicy?->id,
                    'effective_from' => $doj,
                    'is_current' => 1,
                    'auto_shift_selection' => 0,
                    'created_by' => $adminUserId,
                ]);

                if ($salary > 0) {
                    $basic = round($salary * 0.50, 2);
                    $hra = round($salary * 0.20, 2);
                    $net = round($salary * 0.88, 2);

                    EmployeeSalaryRevision::create([
                        'employee_id' => $emp->id,
                        'effective_from' => $doj,
                        'basic_salary' => $basic,
                        'hra' => $hra,
                        'gross_salary' => $salary,
                        'pf' => round($basic * 0.12, 2),
                        'esi' => ($salary <= 21000) ? round($salary * 0.0075, 2) : 0,
                        'pt' => ($salary > 25000) ? 208 : (($salary > 18750) ? 125 : 0),
                        'tds' => 0,
                        'net_salary' => $net,
                        'ctc' => $salary,
                        'is_increment' => 0,
                        'salary_structure_id' => $structure?->id,
                    ]);
                }

                $importedCount++;
            }

            DB::commit();
            $this->command->info("Successfully imported {$importedCount} employees from Indore Ws.xlsx!");

        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error("Error importing: " . $e->getMessage());
        }
    }
}

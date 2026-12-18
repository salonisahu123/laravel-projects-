<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\{
    User, Business, BusinessUnit, Location, Department, Designation, Grade, Employee,
    ShiftPolicy, WeekOffPolicy, LeavePolicy, OvertimePolicy, TimeRule, SalaryStructure,
    EmployeeAddress, EmployeeIdentity, EmployeeAsset, EmployeeFamilyMember, EmployeeDocument,
    EmployeeAdditionalInformation, EmployeeProfile, EmployeePermission, EmployeeLoginAccess,
    EmployeeWorkProfile, EmployeePolicy, EmployeeSalaryRevision, EmployeeShiftHistory,
    ShiftRoster, AttendanceDaily, AttendanceDailyDetail, LeaveRequest, LeaveBalance, Shift,
    LeaveType, UserBusinessSession, EmployeeTdsCapture, EmployeeItDeclarationDetail,
    EpfSetting, EsiSetting, PtaxSetting, LwfSetting, SalaryComponent, SalaryDeduction
};

class ShowroomDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@showroom.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password')
            ]
        );
        $userId = $admin->id;

        // Ensure Roles and Permissions exist
        $this->call(RolesAndPermissionsSeeder::class);
        $admin->assignRole('Admin');

        // Create Showroom Roles
        Role::firstOrCreate(['name' => 'Manager']);
        Role::firstOrCreate(['name' => 'Sales Executive']);
        Role::firstOrCreate(['name' => 'Cashier']);

        // 2. Core Business Setup - Showroom Theme
        $business = Business::updateOrCreate(
            ['business_code' => 'S-MOTORS'],
            [
                'business_name' => 'Stellar Auto Showroom',
                'address' => '100 Main Street, Auto Plaza',
                'city' => 'Metropolis',
                'state' => 'Central State',
                'pincode' => '110001',
                'business_constitution' => 'Private Limited',
                'current_step' => 6,
                'is_completed' => true,
                'status' => 'active',
                'user_id' => $userId,
            ]
        );

        $businessUnit = BusinessUnit::updateOrCreate(
            ['business_id' => $business->id, 'unit_name' => 'Main Showroom'],
            ['report_title' => 'Main Branch', 'user_id' => $userId]
        );

        // Statutory Settings Setup (Simplified)
        EpfSetting::updateOrCreate(
            ['business_id' => $business->id],
            [
                'user_id' => $userId,
                'effective_from' => '2023-01-01',
                'employee_contribution_rate' => 12.00,
                'employer_contribution_rate' => 12.00,
                'pension_contribution_rate' => 8.33,
                'edli_contribution_rate' => 0.50,
                'admin_charges_rate' => 0.50,
                'wage_ceiling' => 15000,
                'is_enabled' => true,
            ]
        );

        $location = Location::updateOrCreate(
            ['business_id' => $business->id, 'name' => 'City Center Showroom'],
            ['state' => 'Central State', 'user_id' => $userId]
        );

        // Showroom Departments
        $deptSales = Department::updateOrCreate(['business_id' => $business->id, 'name' => 'Sales'], ['user_id' => $userId]);
        $deptFinance = Department::updateOrCreate(['business_id' => $business->id, 'name' => 'Finance'], ['user_id' => $userId]);
        $deptService = Department::updateOrCreate(['business_id' => $business->id, 'name' => 'Service Center'], ['user_id' => $userId]);

        // Showroom Designations
        $desigManager = Designation::updateOrCreate(['business_id' => $business->id, 'name' => 'Showroom Manager'], ['user_id' => $userId]);
        $desigSalesExec = Designation::updateOrCreate(['business_id' => $business->id, 'name' => 'Sales Executive'], ['user_id' => $userId]);
        $desigCashier = Designation::updateOrCreate(['business_id' => $business->id, 'name' => 'Cashier'], ['user_id' => $userId]);
        $desigMechanic = Designation::updateOrCreate(['business_id' => $business->id, 'name' => 'Lead Mechanic'], ['user_id' => $userId]);

        $gradeA = Grade::updateOrCreate(['business_id' => $business->id, 'name' => 'Senior Management'], ['user_id' => $userId]);
        $gradeB = Grade::updateOrCreate(['business_id' => $business->id, 'name' => 'Staff'], ['user_id' => $userId]);

        // Setup Policies
        $shiftGeneral = Shift::updateOrCreate(
            ['business_id' => $business->id, 'name' => 'Showroom General Shift'],
            [
                'code' => 'SG-01', 'start_time' => '10:00:00', 'end_time' => '19:00:00',
                'break_time_minutes' => 60, 'shift_type' => 'fixed', 'status' => 'active', 'user_id' => $userId,
            ]
        );

        $shiftPolicy = ShiftPolicy::updateOrCreate(
            ['business_id' => $business->id, 'name' => 'Showroom Shift Policy'],
            ['is_default' => true, 'default_shift_id' => $shiftGeneral->id, 'user_id' => $userId]
        );

        $weekOffPolicy = WeekOffPolicy::updateOrCreate(
            ['business_id' => $business->id, 'name' => 'Showroom 6-Day Week (Tuesday Off)'],
            [
                'is_default' => true,
                'tuesday_weeks' => json_encode([1, 2, 3, 4, 5]), // Tuesday is weekly off for showroom
                'user_id' => $userId,
            ]
        );

        $leaveTypeAL = LeaveType::updateOrCreate(
            ['business_id' => $business->id, 'name' => 'Annual Leave'],
            ['short_name' => 'AL', 'is_paid_leave' => true, 'user_id' => $userId]
        );

        $leavePolicy = LeavePolicy::updateOrCreate(
            ['business_id' => $business->id, 'leave_type_id' => $leaveTypeAL->id],
            [
                'policy_description' => 'Showroom Annual Leave',
                'jan_grant' => 2, 'feb_grant' => 2, 'grant_leaves' => true, 'user_id' => $userId,
            ]
        );

        $overtimePolicy = OvertimePolicy::updateOrCreate(
            ['business_id' => $business->id, 'policy_name' => 'Standard OT'],
            ['auth_id' => $userId]
        );

        // Salary Components (Variable, Units, Deductions)
        SalaryComponent::updateOrCreate(
            ['name' => 'Performance Bonus', 'business_id' => $business->id],
            ['active' => true, 'short_name' => 'BONUS', 'auth_id' => $userId]
        );

        SalaryComponent::updateOrCreate(
            ['name' => 'Overtime Allowance', 'business_id' => $business->id],
            ['active' => true, 'short_name' => 'OT', 'auth_id' => $userId]
        );

        SalaryComponent::updateOrCreate(
            ['name' => 'Production Units', 'business_id' => $business->id],
            ['active' => true, 'short_name' => 'UNITS', 'auth_id' => $userId]
        );

        SalaryDeduction::updateOrCreate(
            ['name' => 'Canteen Deduction', 'business_id' => $business->id],
            ['active' => true, 'short_name' => 'CANTEEN', 'auth_id' => $userId]
        );
        
        SalaryDeduction::updateOrCreate(
            ['name' => 'Late Fine', 'business_id' => $business->id],
            ['active' => true, 'short_name' => 'LATE', 'auth_id' => $userId]
        );

        // Create Employees
        $employeesData = [
            [
                'code' => 'EMP-001', 'first' => 'Rajesh', 'last' => 'Kumar', 'email' => 'manager@showroom.com',
                'role' => 'Manager', 'dept' => $deptSales->id, 'desig' => $desigManager->id, 'grade' => $gradeA->id,
                'salary' => 1500000, 'basic' => 60000
            ],
            [
                'code' => 'EMP-002', 'first' => 'Amit', 'last' => 'Sharma', 'email' => 'sales1@showroom.com',
                'role' => 'Sales Executive', 'dept' => $deptSales->id, 'desig' => $desigSalesExec->id, 'grade' => $gradeB->id,
                'salary' => 600000, 'basic' => 25000
            ],
            [
                'code' => 'EMP-003', 'first' => 'Priya', 'last' => 'Singh', 'email' => 'sales2@showroom.com',
                'role' => 'Sales Executive', 'dept' => $deptSales->id, 'desig' => $desigSalesExec->id, 'grade' => $gradeB->id,
                'salary' => 550000, 'basic' => 22000
            ],
            [
                'code' => 'EMP-004', 'first' => 'Vikram', 'last' => 'Patel', 'email' => 'cashier@showroom.com',
                'role' => 'Cashier', 'dept' => $deptFinance->id, 'desig' => $desigCashier->id, 'grade' => $gradeB->id,
                'salary' => 450000, 'basic' => 20000
            ],
        ];

        foreach ($employeesData as $empData) {
            $user = User::firstOrCreate(
                ['email' => $empData['email']],
                [
                    'name' => $empData['first'] . ' ' . $empData['last'],
                    'password' => Hash::make('password')
                ]
            );
            $user->assignRole($empData['role']);

            $employee = Employee::updateOrCreate(
                ['employee_code' => $empData['code'], 'business_id' => $business->id],
                [
                    'first_name' => $empData['first'],
                    'last_name' => $empData['last'],
                    'email' => $empData['email'],
                    'phone' => '98000' . rand(10000, 99999),
                    'gender' => 'Male',
                    'dob' => '1990-01-01',
                    'joining_date' => '2022-01-01',
                    'status' => 'active',
                    'user_id' => $user->id,
                    'otp' => rand(100000, 999999),
                ]
            );

            EmployeeWorkProfile::updateOrCreate(
                ['employee_id' => $employee->id, 'designation_id' => $empData['desig']],
                [
                    'effective_from' => '2022-01-01',
                    'business_unit_id' => $businessUnit->id,
                    'location_id' => $location->id,
                    'department_id' => $empData['dept'],
                    'grade_id' => $empData['grade'],
                    'is_current' => true,
                ]
            );

            $policy = EmployeePolicy::updateOrCreate(
                ['employee_id' => $employee->id, 'is_current' => true],
                [
                    'business_id' => $business->id,
                    'effective_from' => '2022-01-01',
                    'shift_policy_id' => $shiftPolicy->id,
                    'week_off_policy_id' => $weekOffPolicy->id,
                    'overtime_policy_id' => $overtimePolicy->id,
                    'auto_shift_selection' => false,
                    'updated_by' => $userId,
                ]
            );
            $policy->leavePolicies()->sync([$leavePolicy->id]);

            EmployeeSalaryRevision::updateOrCreate(
                ['employee_id' => $employee->id, 'effective_from' => '2022-01-01'],
                [
                    'ctc' => $empData['salary'],
                    'gross_salary' => $empData['salary'] / 12,
                    'basic_salary' => $empData['basic'],
                    'is_increment' => true,
                ]
            );

            // Attendance Data for last 7 days
            $today = Carbon::now();
            for ($i = 0; $i < 7; $i++) {
                $date = Carbon::now()->subDays(6 - $i)->format('Y-m-d');
                ShiftRoster::updateOrCreate(
                    ['employee_id' => $employee->id, 'roster_date' => $date],
                    [
                        'business_id' => $business->id,
                        'shift_id' => $shiftGeneral->id,
                        'is_published' => true,
                        'assigned_by' => $userId,
                    ]
                );

                $dayName = Carbon::parse($date)->format('l');
                if ($dayName !== 'Tuesday') { // Weekly off for showroom
                    $daily = AttendanceDaily::updateOrCreate(
                        ['employee_id' => $employee->id, 'attendance_date' => $date],
                        [
                            'business_id' => $business->id,
                            'day' => $dayName,
                            'status' => 'Present',
                            'working_time_for_day' => 540,
                            'total_working_time' => 540,
                        ]
                    );
                    AttendanceDailyDetail::updateOrCreate(
                        ['attendance_daily_id' => $daily->id, 'employee_id' => $employee->id, 'business_id' => $business->id],
                        [
                            'punch_in_time' => $date . ' 10:00:00',
                            'punch_out_time' => $date . ' 19:00:00',
                            'device_name' => 'Biometric',
                            'total_working_time' => 540,
                            'status_daily' => 'punched_out'
                        ]
                    );
                }
            }

            LeaveBalance::updateOrCreate(
                ['employee_id' => $employee->id, 'leave_type_id' => $leaveTypeAL->id],
                ['balance' => 10, 'business_id' => $business->id]
            );
        }

        // Add dummy Leave Request for Sales Executive
        $emp2 = Employee::where('employee_code', 'EMP-002')->first();
        if ($emp2) {
            LeaveRequest::updateOrCreate(
                ['employee_id' => $emp2->id, 'from_date' => Carbon::now()->addDays(2)->format('Y-m-d')],
                [
                    'business_id' => $business->id,
                    'leave_type_id' => $leaveTypeAL->id,
                    'to_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
                    'total_days' => 2,
                    'reason' => 'Family Function',
                    'status' => 'approved'
                ]
            );
        }
    }
}

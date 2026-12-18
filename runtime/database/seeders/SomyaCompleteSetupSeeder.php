<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Business;
use App\Models\Location;
use App\Models\Department;
use App\Models\BusinessUnit;
use App\Models\Designation;
use App\Models\CostCenter;
use App\Models\Grade;
use App\Models\Shift;
use App\Models\TimeRule;
use App\Models\ShiftPolicy;
use App\Models\WeekOffPolicy;
use App\Models\AttendanceSetting;
use App\Models\LeaveType;
use App\Models\LeavePolicy;
use App\Models\Holiday;
use App\Models\SalaryComponent;
use App\Models\SalaryDeduction;
use App\Models\SalaryStructure;
use App\Models\SalaryStructureRule;
use App\Models\EpfSetting;
use App\Models\EsiSetting;
use App\Models\PtaxSetting;
use App\Models\PtaxSlab;
use App\Models\LwfSetting;
use App\Models\IncomeTaxSetting;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\DB;

class SomyaCompleteSetupSeeder extends Seeder
{
    public function run()
    {
        $adminUserId = 1;

        $businesses = Business::all();
        if ($businesses->isEmpty()) {
            $this->command->error("No businesses found in database!");
            return;
        }

        $standardDesignations = [
            // Management & Leadership
            ['name' => 'GROUP CEO', 'is_default' => 0],
            ['name' => 'CEO', 'is_default' => 0],
            ['name' => 'CFO', 'is_default' => 0],
            ['name' => 'General Manager', 'is_default' => 0],
            ['name' => 'GM-SALES', 'is_default' => 0],
            ['name' => 'Showroom Manager', 'is_default' => 0],
            ['name' => 'BRANCH MANAGER', 'is_default' => 0],
            ['name' => 'Works Manager', 'is_default' => 0],
            ['name' => 'Service Manager', 'is_default' => 0],
            ['name' => 'Bodyshop Incharge', 'is_default' => 0],
            ['name' => 'Accounts Manager', 'is_default' => 0],
            ['name' => 'HR Manager', 'is_default' => 0],
            ['name' => 'Spare Parts Manager', 'is_default' => 0],
            ['name' => 'STORE MANAGER', 'is_default' => 0],
            ['name' => 'ASST STORE INCHARGE', 'is_default' => 0],
            ['name' => 'DIGITAL MANAGER', 'is_default' => 0],
            ['name' => 'ACCESSORIES MANAGER', 'is_default' => 0],
            ['name' => 'FINANCE MANAGER', 'is_default' => 0],
            ['name' => 'FINANCE INSURANCE HEAD', 'is_default' => 0],
            ['name' => 'RTO MANAGER', 'is_default' => 0],
            ['name' => 'EDP MANAGER', 'is_default' => 0],
            ['name' => 'CX MANAGER', 'is_default' => 0],
            ['name' => 'EV CXM', 'is_default' => 0],

            // Sales & Front Office
            ['name' => 'Sales Manager', 'is_default' => 0],
            ['name' => 'Team Leader', 'is_default' => 0],
            ['name' => 'Team Leader - Sales', 'is_default' => 0],
            ['name' => 'Senior Sales Consultant', 'is_default' => 0],
            ['name' => 'Sales Executive', 'is_default' => 1],
            ['name' => 'SALES CONSULTANT', 'is_default' => 0],
            ['name' => 'SALES CONSULTANT LMM', 'is_default' => 0],
            ['name' => 'EV SALES CONSULTANT', 'is_default' => 0],
            ['name' => 'SALES CONSULTANT EV', 'is_default' => 0],
            ['name' => 'ICRE', 'is_default' => 0],
            ['name' => 'Relationship Manager', 'is_default' => 0],
            ['name' => 'RECEPTIONIST', 'is_default' => 0],
            ['name' => 'Telecaller / Receptionist', 'is_default' => 0],
            ['name' => 'CRM Executive', 'is_default' => 0],
            ['name' => 'BACK OFFICE', 'is_default' => 0],
            ['name' => 'PA', 'is_default' => 0],

            // Accounts & Finance
            ['name' => 'SENIOUR ACCOUNTS', 'is_default' => 0],
            ['name' => 'Senior Accountant', 'is_default' => 0],
            ['name' => 'SR.ACCOUNT EXECUTIVE', 'is_default' => 0],
            ['name' => 'ACCOUNT EXECUTIVE', 'is_default' => 0],
            ['name' => 'Accountant / Cashier', 'is_default' => 0],
            ['name' => 'CASHIER', 'is_default' => 0],
            ['name' => 'FINANCE EXECUTIVE', 'is_default' => 0],
            ['name' => 'INSURANCE EXECUTIVE', 'is_default' => 0],

            // Operations, RTO, EDP & HR
            ['name' => 'RTO INCHARGE', 'is_default' => 0],
            ['name' => 'RTO EXECUTIVE', 'is_default' => 0],
            ['name' => 'EDP EXECUTIVE', 'is_default' => 0],
            ['name' => 'HR Executive', 'is_default' => 0],
            ['name' => 'HR-ADMIN', 'is_default' => 0],
            ['name' => 'ADMIN EXECUTIVE', 'is_default' => 0],
            ['name' => 'Billing Executive', 'is_default' => 0],

            // PDI, Stock & Accessories
            ['name' => 'PDI INCHARGE', 'is_default' => 0],
            ['name' => 'PDI STOCK INCHARGE', 'is_default' => 0],
            ['name' => 'PDI Executive', 'is_default' => 0],
            ['name' => 'TD MARSHALL', 'is_default' => 0],
            ['name' => 'ACCESSORIES FITTER', 'is_default' => 0],
            ['name' => 'Store Keeper', 'is_default' => 0],

            // Workshop, Bodyshop & Technical
            ['name' => 'Service Advisor', 'is_default' => 0],
            ['name' => 'Floor Supervisor', 'is_default' => 0],
            ['name' => 'Master Technician', 'is_default' => 0],
            ['name' => 'Senior Technician', 'is_default' => 0],
            ['name' => 'Technician / Mechanic', 'is_default' => 0],
            ['name' => 'TECHNICIAN', 'is_default' => 0],
            ['name' => 'HEAD TECHNICIAN', 'is_default' => 0],
            ['name' => 'Co-Tech', 'is_default' => 0],
            ['name' => 'CO-TEK', 'is_default' => 0],
            ['name' => 'TRAINEE CO-TEK', 'is_default' => 0],
            ['name' => 'E-TECH', 'is_default' => 0],
            ['name' => 'FITTER', 'is_default' => 0],
            ['name' => 'FLOOR INCHARGE', 'is_default' => 0],
            ['name' => 'FLOOR QUALITY CONTROLLER', 'is_default' => 0],
            ['name' => 'ELECTRICIAN', 'is_default' => 0],
            ['name' => 'Auto Electrician', 'is_default' => 0],
            ['name' => 'Denter', 'is_default' => 0],
            ['name' => 'DENTER', 'is_default' => 0],
            ['name' => 'PAINTER', 'is_default' => 0],
            ['name' => 'POLISHER', 'is_default' => 0],
            ['name' => 'ABM BODYSHOP', 'is_default' => 0],
            ['name' => 'B/S MANAGER', 'is_default' => 0],
            ['name' => 'RM-BODYSHOP', 'is_default' => 0],
            ['name' => 'CEO AFTER SALES', 'is_default' => 0],
            ['name' => 'SERVICE MANAGER', 'is_default' => 0],
            ['name' => 'ASST SPARE PARTS', 'is_default' => 0],
            ['name' => 'GROUP SPARE PARTS MANAGER', 'is_default' => 0],
            ['name' => 'PARTS EXECUTIVE', 'is_default' => 0],
            ['name' => 'PARTS MANAGER', 'is_default' => 0],
            ['name' => 'STORE EXECUTIVE', 'is_default' => 0],
            ['name' => 'TOOL ROOM INCHARGE', 'is_default' => 0],
            ['name' => 'MAINTAINANCE INCHARGE', 'is_default' => 0],
            ['name' => 'MJC', 'is_default' => 0],
            ['name' => 'WARRANTY INCHARGE', 'is_default' => 0],
            ['name' => 'WARRANTY MANAGER', 'is_default' => 0],
            ['name' => 'WARRENTY ADMIN', 'is_default' => 0],
            ['name' => 'WARRENTY EXECTIVE', 'is_default' => 0],
            ['name' => 'WARRENTY MANAGER', 'is_default' => 0],
            ['name' => 'PMILE TRAINER', 'is_default' => 0],
            ['name' => 'CORPORATE MANAGER', 'is_default' => 0],
            ['name' => 'GENRAL MANAGER', 'is_default' => 0],
            ['name' => 'TECHNICIAN-LEAF SPRING', 'is_default' => 0],
            ['name' => 'WASHING SUPERVISOR', 'is_default' => 0],
            ['name' => 'HK SUPERVISOR', 'is_default' => 0],
            ['name' => 'HK BOY', 'is_default' => 0],
            ['name' => 'HK LADY', 'is_default' => 0],
            ['name' => 'HELPER', 'is_default' => 0],

            // Support, Driver & Housekeeping
            ['name' => 'Driver', 'is_default' => 0],
            ['name' => 'DRIVER', 'is_default' => 0],
            ['name' => 'Security Guard', 'is_default' => 0],
            ['name' => 'SECURITY GUARD', 'is_default' => 0],
            ['name' => 'WASHING BOY', 'is_default' => 0],
            ['name' => 'YARD BOY', 'is_default' => 0],
            ['name' => 'PANTRY BOY', 'is_default' => 0],
            ['name' => 'PANTRY LADY', 'is_default' => 0],
            ['name' => 'HOUSEKEEPING LADY', 'is_default' => 0],
            ['name' => 'HOUSEKEEPING BOY', 'is_default' => 0],
            ['name' => 'SWEEPER', 'is_default' => 0],
        ];

        $standardCostCenters = [
            // Generic Dealership CCs
            ['name' => 'Sales Division CC', 'is_default' => 1],
            ['name' => 'Workshop / Service CC', 'is_default' => 0],
            ['name' => 'Bodyshop CC', 'is_default' => 0],
            ['name' => 'Administration & Accounts CC', 'is_default' => 0],
            // Client Region / Cluster CCs from Indore Sales
            ['name' => 'INDORE SHOWROOM', 'is_default' => 0],
            ['name' => 'RAU S/R', 'is_default' => 0],
            ['name' => 'DHAR-DHAMNOD-BADNAWAR', 'is_default' => 0],
            ['name' => 'KHARGONE SHOWROOM', 'is_default' => 0],
            ['name' => 'KUKSHI-MANAWAR SHOWROOM', 'is_default' => 0],
            // Client Workshop CCs from Indore Ws
            ['name' => 'Indore Workshop Onroll', 'is_default' => 0],
            ['name' => 'Indore Workshop Offroll', 'is_default' => 0],
            ['name' => 'RAU W/S ONROLL', 'is_default' => 0],
            ['name' => 'RAU W/S OFFROLL', 'is_default' => 0],
            ['name' => 'RAU B/S ONROLL', 'is_default' => 0],
            ['name' => 'RAU B/S OFFROLL', 'is_default' => 0],
            ['name' => 'Dhar Workshop Onroll', 'is_default' => 0],
            ['name' => 'Dhar Workshop Offroll', 'is_default' => 0],
            ['name' => 'KHARGON WS ONROLL', 'is_default' => 0],
            ['name' => 'KHARGON WS OFFROLL', 'is_default' => 0],
            ['name' => 'Kukshi Ws Onroll', 'is_default' => 0],
            ['name' => 'Kukshi Workshop Offroll', 'is_default' => 0],
        ];

        $standardDepartments = [
            'Sales',
            'Service / Workshop',
            'Bodyshop',
            'Accounts & Finance',
            'HR & Admin',
            'PDI & Stockyard',
            'CRM & Customer Care',
            'Spare Parts & Accessories',
            'HK & Pantry',
            // Specific Client Departments from Indore Sales.xlsx
            'HK & PANTRY',
            'PDI & DRIVER',
            'ACCOUNT',
            'SALES',
            'PERSONAL SALES',
            'HR ADMIN & IT',
            'ENQUIRY',
            'CXM',
            'PICK-UP',
            'ACCESSORIES',
            'SECURITY',
            'INSURANCE',
            'LMM',
            'RTO',
            'EDP',
            'FINANCE',
            'EV',
            'COMMERCIAL',
            // Specific Client Departments from Indore Ws.xlsx
            'Spare Parts',
            'WORKSHOP',
            'PERSONAL',
            'SERVICE',
            'CRM',
            'Commercial',
            'Workshop',
            'HOUSE KEEPING',
            'WARRANTY',
            'WASHING',
        ];

        $standardGrades = [
            'ONROLL',
            'OFFROLL',
            'Grade A - Senior Management',
            'Grade B - Executive / Consultant',
            'Grade C - Technical / Advisor',
            'Grade D - Support Staff / HK / Driver'
        ];

        $prefixes = [
            1 => 'SVM', // Somya Vehicles Mahindra
            2 => 'SAJ', // Somya Autocar Jawa
            3 => 'SCH', // Somya Cars Hyundai
            4 => 'SVS', // Somya Vehicle Solution Mahindra
            5 => 'SAR', // Somya Autolink Renault
            6 => 'SWK', // Somya Wheels Kia
        ];

        $holidaysList = [
            ['name' => 'Republic Day', 'date' => '2026-01-26', 'day' => 'Monday'],
            ['name' => 'Holi', 'date' => '2026-03-04', 'day' => 'Wednesday'],
            ['name' => 'Independence Day', 'date' => '2026-08-15', 'day' => 'Saturday'],
            ['name' => 'Gandhi Jayanti', 'date' => '2026-10-02', 'day' => 'Friday'],
            ['name' => 'Diwali', 'date' => '2026-11-08', 'day' => 'Sunday'],
        ];

        foreach ($businesses as $b) {
            $this->command->info("Configuring complete setup for: {$b->business_name}");

            // 1. Employee Code Settings
            $prefix = $prefixes[$b->id] ?? ('SOM' . $b->id);
            DB::table('employee_code_settings')->updateOrInsert(
                ['business_id' => $b->id],
                [
                    'auto_generate' => 1,
                    'prefix' => $prefix,
                    'length' => 4,
                    'suffix' => null,
                    'next_number' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // 2. Departments
            foreach ($standardDepartments as $deptName) {
                Department::firstOrCreate([
                    'business_id' => $b->id,
                    'name' => $deptName,
                ], [
                    'user_id' => $adminUserId,
                    'is_default' => 0,
                ]);
            }

            // 3. Designations
            foreach ($standardDesignations as $desig) {
                Designation::firstOrCreate([
                    'business_id' => $b->id,
                    'name' => $desig['name'],
                ], [
                    'user_id' => $adminUserId,
                    'is_default' => $desig['is_default'],
                ]);
            }

            // 4. Cost Centers
            foreach ($standardCostCenters as $cc) {
                CostCenter::firstOrCreate([
                    'business_id' => $b->id,
                    'name' => $cc['name'],
                ], [
                    'user_id' => $adminUserId,
                    'is_default' => $cc['is_default'],
                ]);
            }

            // 5. Grades & Employment Roles (ONROLL / OFFROLL)
            foreach ($standardGrades as $grd) {
                Grade::firstOrCreate([
                    'business_id' => $b->id,
                    'name' => $grd,
                ], [
                    'user_id' => $adminUserId,
                ]);
            }

            // 5. Work Shifts
            $shiftGen = Shift::firstOrCreate([
                'business_id' => $b->id,
                'code' => 'GEN',
            ], [
                'user_id' => $adminUserId,
                'name' => 'Showroom General Shift (09:30 - 18:30)',
                'shift_type' => 'General',
                'start_time' => '09:30:00',
                'end_time' => '18:30:00',
                'duration_hours' => 9,
                'duration_minutes' => 0,
                'break_time_minutes' => 60,
                'grace_time_minutes' => 15,
                'payable_hours' => 8,
                'payable_minutes' => 0,
                'min_working_hours' => 4,
                'max_working_hours' => 12,
                'is_default' => 1,
                'color' => '#3b82f6',
                'status' => 'active',
            ]);

            $shiftWs = Shift::firstOrCreate([
                'business_id' => $b->id,
                'code' => 'WS',
            ], [
                'user_id' => $adminUserId,
                'name' => 'Workshop Shift (09:00 - 18:00)',
                'shift_type' => 'General',
                'start_time' => '09:00:00',
                'end_time' => '18:00:00',
                'duration_hours' => 9,
                'duration_minutes' => 0,
                'break_time_minutes' => 60,
                'grace_time_minutes' => 15,
                'payable_hours' => 8,
                'payable_minutes' => 0,
                'min_working_hours' => 4,
                'max_working_hours' => 12,
                'is_default' => 0,
                'color' => '#10b981',
                'status' => 'active',
            ]);

            // 6. Shift Policies
            ShiftPolicy::firstOrCreate([
                'business_id' => $b->id,
                'name' => 'Showroom Standard Shift Policy',
            ], [
                'user_id' => $adminUserId,
                'description' => 'Default shift policy for showroom sales and support staff',
                'is_default' => 1,
                'default_shift_id' => $shiftGen->id,
                'monday_shift_id' => $shiftGen->id,
                'tuesday_shift_id' => $shiftGen->id,
                'wednesday_shift_id' => $shiftGen->id,
                'thursday_shift_id' => $shiftGen->id,
                'friday_shift_id' => $shiftGen->id,
                'saturday_shift_id' => $shiftGen->id,
                'sunday_shift_id' => null,
            ]);

            ShiftPolicy::firstOrCreate([
                'business_id' => $b->id,
                'name' => 'Workshop Service Shift Policy',
            ], [
                'user_id' => $adminUserId,
                'description' => 'Shift policy for technicians, mechanics and service advisors',
                'is_default' => 0,
                'default_shift_id' => $shiftWs->id,
                'monday_shift_id' => $shiftWs->id,
                'tuesday_shift_id' => $shiftWs->id,
                'wednesday_shift_id' => $shiftWs->id,
                'thursday_shift_id' => $shiftWs->id,
                'friday_shift_id' => $shiftWs->id,
                'saturday_shift_id' => $shiftWs->id,
                'sunday_shift_id' => null,
            ]);

            // 7. Time Rules
            TimeRule::firstOrCreate([
                'business_id' => $b->id,
                'time_basis' => 'Late Coming',
            ], [
                'user_id' => $adminUserId,
                'from_hours' => 0,
                'from_minutes' => 15,
                'to_hours' => 2,
                'to_minutes' => 0,
                'mark_only_if_present' => 1,
                'is_active' => 1,
                'warning_occurrences' => '3',
                'attendance_occurrences' => '3',
                'attendance_status' => 'Absent',
                'attendance_update_type' => 'Half Day',
            ]);

            // 8. Week Off Policies
            WeekOffPolicy::firstOrCreate([
                'business_id' => $b->id,
                'name' => 'Standard Sunday Week Off',
            ], [
                'user_id' => $adminUserId,
                'description' => 'Every Sunday is paid weekly off',
                'is_default' => 1,
                'is_payable' => 1,
                'sunday_weeks' => 'All',
            ]);

            WeekOffPolicy::firstOrCreate([
                'business_id' => $b->id,
                'name' => 'Rotational 1-Day Week Off',
            ], [
                'user_id' => $adminUserId,
                'description' => 'Rotational off for retail showroom staff who work on Sundays',
                'is_default' => 0,
                'is_payable' => 1,
                'tuesday_weeks' => 'All',
            ]);

            // 9. Attendance Settings
            AttendanceSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'user_id' => $adminUserId,
                    'manual_attendance_enabled' => 1,
                    'enable_manual_attendance' => 1,
                    'default_attendance' => 'Present',
                    'mark_out_every_second_punch' => 1,
                    'holidays_payable' => 1,
                    'holiday_sandwich_rule' => 0,
                    'week_off_sandwich_rule' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // 10. General Settings
            GeneralSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'pan' => $b->pan_number,
                    'default_probation_period' => 90,
                    'default_notice_period' => 30,
                    'auto_confirm' => 0,
                    'notify_employee' => 1,
                    'notify_manager' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // 11. Leave Types & Policies
            $ltCL = LeaveType::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'CL',
            ], [
                'user_id' => $adminUserId,
                'name' => 'Casual Leave',
                'color' => '#10B981',
                'description' => '12 days Casual Leave per year',
                'status' => 'active',
                'is_paid_leave' => 1,
                'maintain_leave_balance' => 1,
                'track_balance' => 1,
                'allow_leave_requests' => 1,
                'advance_leave_days' => 3,
                'monthly_limit' => 2,
            ]);

            $ltSL = LeaveType::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'SL',
            ], [
                'user_id' => $adminUserId,
                'name' => 'Sick Leave',
                'color' => '#EF4444',
                'description' => '8 days Sick Leave per year',
                'status' => 'active',
                'is_paid_leave' => 1,
                'maintain_leave_balance' => 1,
                'track_balance' => 1,
                'allow_leave_requests' => 1,
                'monthly_limit' => 2,
            ]);

            $ltEL = LeaveType::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'EL',
            ], [
                'user_id' => $adminUserId,
                'name' => 'Earned Leave / Privilege Leave',
                'color' => '#3B82F6',
                'description' => '15 days Earned Leave per year (Carry Forward / Encashable)',
                'status' => 'active',
                'is_paid_leave' => 1,
                'maintain_leave_balance' => 1,
                'track_balance' => 1,
                'allow_leave_requests' => 1,
            ]);

            $ltLWP = LeaveType::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'LWP',
            ], [
                'user_id' => $adminUserId,
                'name' => 'Leave Without Pay',
                'color' => '#6B7280',
                'description' => 'Unpaid absence',
                'status' => 'active',
                'is_paid_leave' => 0,
                'maintain_leave_balance' => 0,
                'track_balance' => 0,
                'allow_leave_requests' => 1,
            ]);

            LeavePolicy::firstOrCreate([
                'business_id' => $b->id,
                'leave_type_id' => $ltCL->id,
            ], [
                'user_id' => $adminUserId,
                'policy_description' => '1 CL credited per month (Total 12 per year)',
                'grant_leaves' => 1,
                'minimum_presence_days' => 15,
                'jan_grant' => 1, 'feb_grant' => 1, 'mar_grant' => 1, 'apr_grant' => 1,
                'may_grant' => 1, 'jun_grant' => 1, 'jul_grant' => 1, 'aug_grant' => 1,
                'sep_grant' => 1, 'oct_grant' => 1, 'nov_grant' => 1, 'dec_grant' => 1,
                'during_probation' => 1,
                'after_probation' => 1,
                'auto_apply' => 1,
            ]);

            LeavePolicy::firstOrCreate([
                'business_id' => $b->id,
                'leave_type_id' => $ltSL->id,
            ], [
                'user_id' => $adminUserId,
                'policy_description' => '8 SL credited per year',
                'grant_leaves' => 1,
                'minimum_presence_days' => 15,
                'jan_grant' => 1, 'feb_grant' => 1, 'mar_grant' => 1, 'apr_grant' => 1,
                'may_grant' => 1, 'jun_grant' => 1, 'jul_grant' => 1, 'aug_grant' => 1,
                'during_probation' => 1,
                'after_probation' => 1,
                'auto_apply' => 1,
            ]);

            // 12. Holidays
            $bLocations = Location::where('business_id', $b->id)->get();
            foreach ($bLocations as $loc) {
                foreach ($holidaysList as $h) {
                    Holiday::firstOrCreate([
                        'business_id' => $b->id,
                        'location_id' => $loc->id,
                        'holiday_name' => $h['name'],
                        'date' => $h['date'],
                    ], [
                        'user_id' => $adminUserId,
                        'day' => $h['day'],
                    ]);
                }
            }

            // 13. Salary Components
            $compBasic = SalaryComponent::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'BASIC',
            ], [
                'auth_id' => $adminUserId,
                'name' => 'Basic Salary',
                'unit_type' => 'Paid Days',
                'active' => 1,
                'exclude_from_gross_salary' => 0,
                'hide_in_ctc_reports' => 0,
                'not_payable' => 0,
            ]);

            $compHRA = SalaryComponent::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'HRA',
            ], [
                'auth_id' => $adminUserId,
                'name' => 'House Rent Allowance (HRA)',
                'unit_type' => 'Paid Days',
                'active' => 1,
                'exclude_from_gross_salary' => 0,
                'hide_in_ctc_reports' => 0,
                'not_payable' => 0,
            ]);

            $compConv = SalaryComponent::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'CONV',
            ], [
                'auth_id' => $adminUserId,
                'name' => 'Conveyance Allowance',
                'unit_type' => 'Fixed Salary',
                'active' => 1,
                'exclude_from_gross_salary' => 0,
                'hide_in_ctc_reports' => 0,
                'not_payable' => 0,
            ]);

            $compSpecial = SalaryComponent::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'SPECIAL',
            ], [
                'auth_id' => $adminUserId,
                'name' => 'Special Allowance',
                'unit_type' => 'Paid Days',
                'active' => 1,
                'exclude_from_gross_salary' => 0,
                'hide_in_ctc_reports' => 0,
                'not_payable' => 0,
            ]);

            $compInc = SalaryComponent::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'INC',
            ], [
                'auth_id' => $adminUserId,
                'name' => 'Performance Incentive',
                'unit_type' => 'Variable',
                'active' => 1,
                'exclude_from_gross_salary' => 0,
                'hide_in_ctc_reports' => 0,
                'not_payable' => 0,
            ]);

            $compOT = SalaryComponent::firstOrCreate([
                'business_id' => $b->id,
                'short_name' => 'OT',
            ], [
                'auth_id' => $adminUserId,
                'name' => 'Overtime Pay',
                'unit_type' => 'Paid Hours',
                'active' => 1,
                'exclude_from_gross_salary' => 0,
                'hide_in_ctc_reports' => 0,
                'not_payable' => 0,
            ]);

            // 14. Salary Deductions
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'PF'], [
                'auth_id' => $adminUserId, 'name' => 'Provident Fund (PF)', 'deduction_type' => 'Percent Based', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'ESI'], [
                'auth_id' => $adminUserId, 'name' => 'Employee State Insurance (ESI)', 'deduction_type' => 'Percent Based', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'PT'], [
                'auth_id' => $adminUserId, 'name' => 'Professional Tax (PT)', 'deduction_type' => 'Fixed', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'LWF'], [
                'auth_id' => $adminUserId, 'name' => 'Labour Welfare Fund (LWF)', 'deduction_type' => 'Fixed', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'TDS'], [
                'auth_id' => $adminUserId, 'name' => 'Income Tax (TDS)', 'deduction_type' => 'Variable', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'ADV'], [
                'auth_id' => $adminUserId, 'name' => 'Salary Advance Recovery', 'deduction_type' => 'Variable', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'LOAN'], [
                'auth_id' => $adminUserId, 'name' => 'Loan EMI Recovery', 'deduction_type' => 'Fixed', 'active' => 1
            ]);
            SalaryDeduction::firstOrCreate(['business_id' => $b->id, 'short_name' => 'PENALTY'], [
                'auth_id' => $adminUserId, 'name' => 'Damage & Penalty', 'deduction_type' => 'Variable', 'active' => 1
            ]);

            // 15. Salary Structure & Rules
            $structure = SalaryStructure::firstOrCreate([
                'business_id' => $b->id,
                'structure_name' => 'Standard Dealership CTC Structure',
            ], [
                'auth_id' => $adminUserId,
            ]);

            SalaryStructureRule::firstOrCreate([
                'salary_structure_id' => $structure->id,
                'salary_component_id' => $compBasic->id,
            ], [
                'business_id' => $b->id,
                'auth_id' => $adminUserId,
                'order_no' => 1,
                'calculate_percentage' => 50.00,
                'base_component' => 'CTC',
            ]);

            SalaryStructureRule::firstOrCreate([
                'salary_structure_id' => $structure->id,
                'salary_component_id' => $compHRA->id,
            ], [
                'business_id' => $b->id,
                'auth_id' => $adminUserId,
                'order_no' => 2,
                'calculate_percentage' => 20.00,
                'base_component' => 'CTC',
            ]);

            SalaryStructureRule::firstOrCreate([
                'salary_structure_id' => $structure->id,
                'salary_component_id' => $compSpecial->id,
            ], [
                'business_id' => $b->id,
                'auth_id' => $adminUserId,
                'order_no' => 3,
                'calculate_percentage' => 30.00,
                'base_component' => 'CTC',
            ]);

            // 16. Statutory EPF Settings & Mapping
            EpfSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'user_id' => $adminUserId,
                    'is_enabled' => 1,
                    'effective_from' => '2026-01-01',
                    'employee_contribution_rate' => 12.00,
                    'employer_contribution_rate' => 12.00,
                    'pension_contribution_rate' => 8.33,
                    'edli_contribution_rate' => 0.50,
                    'admin_charges_rate' => 0.50,
                    'wage_ceiling' => 15000.00,
                    'rounding_method' => 'nearest',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            DB::table('business_epf_components')->updateOrInsert(
                ['business_id' => $b->id, 'salary_component_id' => $compBasic->id],
                ['created_at' => now(), 'updated_at' => now()]
            );

            // 17. Statutory ESI Settings & Mapping
            EsiSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'user_id' => $adminUserId,
                    'is_enabled' => 1,
                    'effective_from' => '2026-01-01',
                    'employee_contribution' => 0.75,
                    'employer_contribution' => 3.25,
                    'gross_wage_ceiling' => 21000.00,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            foreach ([$compBasic->id, $compHRA->id, $compConv->id, $compSpecial->id, $compInc->id] as $cid) {
                DB::table('business_esi_components')->updateOrInsert(
                    ['business_id' => $b->id, 'salary_component_id' => $cid],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }

            // 18. Professional Tax Settings & Slabs (Madhya Pradesh)
            PtaxSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'user_id' => $adminUserId,
                    'is_enabled' => 1,
                    'calculation_basis' => 'gross_salary',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $ptSlabs = [
                ['from' => 0.00, 'to' => 18750.00, 'tax' => 0.00],
                ['from' => 18751.00, 'to' => 25000.00, 'tax' => 125.00],
                ['from' => 25001.00, 'to' => null, 'tax' => 208.00],
            ];

            foreach ($ptSlabs as $slab) {
                PtaxSlab::updateOrInsert(
                    [
                        'business_id' => $b->id,
                        'state' => 'Madhya Pradesh',
                        'effective_date' => '2026-01-01',
                        'salary_from' => $slab['from'],
                    ],
                    [
                        'user_id' => $adminUserId,
                        'salary_to' => $slab['to'],
                        'tax_amount' => $slab['tax'],
                        'month' => 'all',
                        'gender' => 'all',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            foreach ([$compBasic->id, $compHRA->id, $compConv->id, $compSpecial->id, $compInc->id] as $cid) {
                DB::table('business_ptax_components')->updateOrInsert(
                    ['business_id' => $b->id, 'salary_component_id' => $cid],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }

            // 19. Labour Welfare Fund (Madhya Pradesh)
            LwfSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'user_id' => $adminUserId,
                    'state' => 'Madhya Pradesh',
                    'is_enabled' => 1,
                    'effective_from' => '2026-01-01',
                    'employee_contribution_type' => 'Fixed Amount',
                    'employee_contribution_amount' => 10.00,
                    'employer_contribution_type' => 'Fixed Amount',
                    'employer_contribution_amount' => 30.00,
                    'deduction_frequency' => 'Half Yearly',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            foreach ([$compBasic->id, $compHRA->id] as $cid) {
                DB::table('business_lwf_components')->updateOrInsert(
                    ['business_id' => $b->id, 'salary_component_id' => $cid],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }

            // 20. Income Tax Setting
            IncomeTaxSetting::updateOrInsert(
                ['business_id' => $b->id],
                [
                    'user_id' => $adminUserId,
                    'enable_tds_deduction' => 1,
                    'declaration_window_open' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info("All 6 businesses successfully configured with complete setup modules!");
    }
}

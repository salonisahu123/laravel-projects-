<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        $permissions = [
            // Dashboards
            'view_dashboards_overview',
            'view_dashboards_attendance',
            'view_dashboards_flight_risk',
            'view_dashboards_org_chart',

            // Helpdesk
            'manage_helpdesk_tickets',
            'manage_helpdesk_access_requests',

            // Employees
            'manage_employees_all',

            // Onboarding
            'manage_onboarding_all',

            // Separation
            'manage_separation_all',

            // Attendance
            'manage_attendance_dashboard',
            'manage_attendance_daily_punches',
            'manage_attendance_daily',
            'manage_attendance_monthly',
            'manage_attendance_manual',
            'manage_attendance_leave_correction',
            'manage_attendance_shift_roster',

            // Data Capture
            'manage_datacapture_salary_variable',
            'manage_datacapture_salary_units',
            'manage_datacapture_deductions',
            'manage_datacapture_tds',
            'manage_datacapture_extra_days',
            'manage_datacapture_extra_hours',
            'manage_datacapture_ot_hours',
            'manage_datacapture_loans',
            'manage_datacapture_it_declarations',
            'manage_datacapture_it_exemptions',
            'manage_datacapture_tds_challans',
            'manage_datacapture_tds_returns',

            // Bulk Updates
            'manage_bulkupdates_employee_import',
            'manage_bulkupdates_employee_options',
            'manage_bulkupdates_employee_address',
            'manage_bulkupdates_bank_details',
            'manage_bulkupdates_salary',
            'manage_bulkupdates_deductions',
            'manage_bulkupdates_work_profile',
            'manage_bulkupdates_policies',
            'manage_bulkupdates_biometric_codes',

            // HR Management
            'manage_hrmanagement_attendance_requests',
            'manage_hrmanagement_leave_requests',
            'manage_hrmanagement_helpdesk_requests',
            'manage_hrmanagement_greetings',
            'manage_hrmanagement_notifications',
            'manage_hrmanagement_policies',
            'manage_hrmanagement_letters',
            'manage_hrmanagement_alerts',
            'manage_hrmanagement_broadcast_alert',
            'manage_hrmanagement_bg_checks',
            'manage_hrmanagement_confirmations',

            // Rewards
            'manage_rewards_leaderboard',
            'manage_rewards_badges',
            'manage_rewards_gifts',
            'manage_rewards_cheers',

            // Performance
            'manage_performance_dashboard',
            'manage_performance_manage_ratings',
            'manage_performance_kra_library',
            'manage_performance_goals_library',
            'manage_performance_360_feedback',
            'manage_performance_appraisal_periods',

            // Reports
            'view_reports_all',

            // Setup
            'manage_setup_all',

            // User Management
            'manage_users_and_roles_users',
            'manage_users_and_roles_roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // create admin role and assign created permissions
        $role = Role::firstOrCreate(['name' => 'Admin']);
        $role->givePermissionTo(Permission::all());

        // Assign to first user if exists
        $user = User::first();
        if ($user) {
            $user->assignRole('Admin');
        }
    }
}

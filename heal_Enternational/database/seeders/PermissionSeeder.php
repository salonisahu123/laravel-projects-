<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [

            'Dashboard',
            'Clients',
            'Companies',
            'Projects',
            'Documents',
            'Document Verification',
            'Document Upload',
            'Form Generator',
            'Form 1',
            'Form 1A',
            'Portal Credentials',
            'Portal Status Sync',
            'Tasks',
            'Messages',
            'Notifications',
            'Audit Logs',
            'Workflow Stages',
            'Project Assignment',
            'Staff Management',
            'Role Management',
            'Permission Management',
            'Profile',
            'Settings',
            'Reports',
            'Application Status',
            'Query Management',
            'Client Onboarding',
            'Compliance Submission',
            'Approved / Rejected Cases',
            'Credential Reveal Logs',

        ];

        foreach ($modules as $module) {

            DB::table('permissions')->insert([

                'role_id' => null,
                'user_id' => null,

                'module_name' => $module,

                'view_own' => 0,
                'view_all' => 0,
                'add' => 0,
                'edit' => 0,
                'delete' => 0,

                'created_at' => now(),
                'updated_at' => now(),

            ]);
        }
    }
}
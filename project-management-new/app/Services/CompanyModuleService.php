<?php

namespace App\Services;

use App\Models\CompanyModule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanyModuleService
{
    /**
     * In-memory cache for request lifecycle.
     */
    protected static array $cache = [];

    /**
     * All registered tenant modules in the system with human metadata.
     */
    public const MODULES = [
        'projects' => [
            'name'        => 'Projects & Workspace',
            'category'    => 'Work & Delivery',
            'icon'        => 'ri-folder-6-line',
            'color'       => '#3b82f6',
            'description' => 'Project workspace, development modules, mobile screens, deliverables & git history.',
        ],
        'tasks' => [
            'name'        => 'Tasks & Kanban',
            'category'    => 'Work & Delivery',
            'icon'        => 'ri-checkbox-circle-line',
            'color'       => '#06b6d4',
            'description' => 'Interactive task boards, task assignments, sub-tasks and status tracking.',
        ],
        'planning' => [
            'name'        => 'Weekly / Monthly Plans',
            'category'    => 'Work & Delivery',
            'icon'        => 'ri-calendar-todo-line',
            'color'       => '#6366f1',
            'description' => 'Digital marketing weekly plans, growth strategies and client deliverables.',
        ],
        'timesheets' => [
            'name'        => 'Timesheet Tracking',
            'category'    => 'Work & Delivery',
            'icon'        => 'ri-time-line',
            'color'       => '#f59e0b',
            'description' => 'Employee daily work logs, billable hours tracking and timesheet approval workflows.',
        ],
        'testings' => [
            'name'        => 'Testing & QA Management',
            'category'    => 'Work & Delivery',
            'icon'        => 'ri-test-tube-line',
            'color'       => '#10b981',
            'description' => 'Real-time QA test cases, execution runs, defect/bug tracking, and module reports.',
        ],
        'performance' => [
            'name'        => 'Performance Analytics',
            'category'    => 'Work & Delivery',
            'icon'        => 'ri-line-chart-line',
            'color'       => '#8b5cf6',
            'description' => 'Live performance grading, deliverable KPIs, task metrics and employee reviews.',
        ],
        'leads' => [
            'name'        => 'CRM & Leads',
            'category'    => 'CRM & Sales',
            'icon'        => 'ri-user-search-line',
            'color'       => '#ec4899',
            'description' => 'Lead pipeline, opportunities, lead statuses, sources and conversions.',
        ],
        'clients' => [
            'name'        => 'Client Directory',
            'category'    => 'CRM & Sales',
            'icon'        => 'ri-briefcase-4-line',
            'color'       => '#14b8a6',
            'description' => 'Client profiles, company deliverables, client onboarding and portal view.',
        ],
        'quotations' => [
            'name'        => 'Quotations',
            'category'    => 'CRM & Sales',
            'icon'        => 'ri-file-text-line',
            'color'       => '#f97316',
            'description' => 'Formal cost estimates, proposals, PDF downloads and invoice conversion.',
        ],
        'chats' => [
            'name'        => 'Unified Chats',
            'category'    => 'Collaboration',
            'icon'        => 'ri-message-3-line',
            'color'       => '#22c55e',
            'description' => 'Real-time WhatsApp-style chat hub for projects, tickets and team channels.',
        ],
        'meetings' => [
            'name'        => 'Events & Meetings',
            'category'    => 'Collaboration',
            'icon'        => 'ri-calendar-event-line',
            'color'       => '#a855f7',
            'description' => 'Interactive calendar, client meetings, video conferences and Minutes of Meeting (MOM).',
        ],
        'tickets' => [
            'name'        => 'Support Tickets',
            'category'    => 'Collaboration',
            'icon'        => 'ri-customer-service-2-line',
            'color'       => '#ef4444',
            'description' => 'Client support desk, internal issue tracker, ticket status and staff assignments.',
        ],
        'employees' => [
            'name'        => 'Employee Directory',
            'category'    => 'Organization',
            'icon'        => 'ri-user-settings-line',
            'color'       => '#3b82f6',
            'description' => 'Staff profiles, joining details, employee codes, activity audit and roles.',
        ],
        'departments' => [
            'name'        => 'Departments',
            'category'    => 'Organization',
            'icon'        => 'ri-node-tree',
            'color'       => '#0284c7',
            'description' => 'Company departmental structure (Engineering, Marketing, HR, Sales, Design).',
        ],
        'teams' => [
            'name'        => 'Teams & Pods',
            'category'    => 'Organization',
            'icon'        => 'ri-group-line',
            'color'       => '#059669',
            'description' => 'Cross-functional project teams, lead managers and team member assignments.',
        ],
        'roles_permissions' => [
            'name'        => 'Roles & Permissions',
            'category'    => 'Access & Security',
            'icon'        => 'ri-shield-keyhole-line',
            'color'       => '#475569',
            'description' => 'Granular view, add, edit, delete and view-all permissions per role.',
        ],
    ];

    /**
     * Get metadata of all modules.
     */
    public static function getModules(): array
    {
        return self::MODULES;
    }

    /**
     * Get or create company module permissions row.
     */
    public static function getCompanyModules(int $companyId): CompanyModule
    {
        if (isset(self::$cache[$companyId])) {
            return self::$cache[$companyId];
        }

        $record = CompanyModule::firstOrCreate(
            ['company_id' => $companyId],
            [
                'projects'          => true,
                'tasks'             => true,
                'planning'          => true,
                'timesheets'        => true,
                'testings'          => true,
                'performance'       => true,
                'leads'             => true,
                'clients'           => true,
                'quotations'        => true,
                'chats'             => true,
                'meetings'          => true,
                'tickets'           => true,
                'employees'         => true,
                'departments'       => true,
                'teams'             => true,
                'roles_permissions' => true,
            ]
        );

        self::$cache[$companyId] = $record;
        return $record;
    }

    /**
     * Check if a specific module is enabled for a given company (or active session scope).
     */
    public static function hasModule(string $moduleKey, ?int $companyId = null, ?User $user = null): bool
    {
        // If companyId is not explicitly provided, resolve from user or active tenant session
        if ($companyId === null) {
            $user = $user ?: Auth::user();
            if (!$user) {
                return false;
            }

            $companyId = TenantManager::getActiveCompanyId();
            if ($companyId === null) {
                if ($user->is_admin === 'COM') {
                    $companyId = (int)$user->id;
                } elseif (in_array($user->is_admin, ['EMP', 'CLI', 'CLT'], true)) {
                    $companyId = (int)($user->company_id ?: 102);
                }
            }

            // If Super Admin is viewing "All Companies" globally, all modules are accessible
            if ($user->is_admin === 'ADM' && $companyId === null) {
                return true;
            }
        }

        // If no company context could be resolved, default allow
        if (!$companyId) {
            return true;
        }

        $record = self::getCompanyModules($companyId);
        return (bool)($record->{$moduleKey} ?? false);
    }

    /**
     * Combined check: Both Company has Module enabled AND User has Role permission.
     */
    public static function canAccess(string $moduleKey, ?string $permissionField = null, ?User $user = null): bool
    {
        $user = $user ?: Auth::user();
        if (!$user) {
            return false;
        }

        // 1. Company Module Check
        if (!self::hasModule($moduleKey, null, $user)) {
            return false;
        }

        // 2. Super Admin always has role permission
        if ($user->is_admin === 'ADM') {
            return true;
        }

        // 3. Company Admin has full role permission within enabled company modules
        if ($user->is_admin === 'COM') {
            return true;
        }

        // 4. Staff / Client role permission check
        if (!$permissionField) {
            return true;
        }

        $permission = DB::table('permissions')
            ->where('role_id', $user->role_id)
            ->first();

        if (!$permission) {
            return false;
        }

        return (int)($permission->{$permissionField} ?? 1) === 2;
    }

    /**
     * Update module permissions for a company.
     * When $isFullSync is true (default form submit), keys not present are disabled.
     * When $isFullSync is false, only specified keys in $modules are updated.
     */
    public static function updateCompanyModules(int $companyId, array $modules, bool $isFullSync = true): CompanyModule
    {
        $record = self::getCompanyModules($companyId);

        $payload = [];
        if ($isFullSync) {
            foreach (array_keys(self::MODULES) as $key) {
                $payload[$key] = !empty($modules[$key]);
            }
        } else {
            foreach ($modules as $key => $val) {
                if (array_key_exists($key, self::MODULES)) {
                    $payload[$key] = (bool)$val;
                }
            }
        }

        $record->update($payload);
        self::$cache[$companyId] = $record->fresh();

        return self::$cache[$companyId];
    }
}

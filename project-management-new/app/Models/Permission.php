<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [

        'auth_id',
        'company_id',
        'role_id',

        // ================= DASHBOARD =================
        'dash_show',

        // ================= COMPANY =================
        'all_company_view',
        'company_add',
        'company_edit',
        'company_delete',
        'company_show',

        // ================= DEPARTMENT =================
        'all_department_view',
        'department_add',
        'department_edit',
        'department_delete',
        'department_show',

        // ================= TEAM =================
        'all_team_view',
        'team_add',
        'team_edit',
        'team_delete',
        'team_show',

        // ================= LEADS =================
        'lead_show',
        'lead_add',
        'lead_edit',
        'lead_delete',
        'all_lead_view',

        'lead_status_show',
        'lead_status_add',
        'lead_status_edit',
        'lead_status_delete',
        'lead_status_change',
        'all_lead_status_view',

        'lead_source_show',
        'lead_source_add',
        'lead_source_edit',
        'lead_source_delete',
        'all_lead_source_view',

        // ================= ROLES =================
        'role_show',
        'role_add',
        'role_edit',
        'role_delete',
        'all_role_view',

        // ================= PERMISSIONS =================
        'permission_show',
        'permission_add',
        'permission_edit',
        'permission_delete',
        'all_permission_view',

        // ================= ACTIVITY LOGS & DB SPACE =================
        'activity_log_view',
        'activity_log_delete',

        // ================= PROJECTS =================
        'project_show',
        'project_add',
        'project_edit',
        'project_delete',
        'project_status_change',
        'all_project_view',
        'project_full_info_view',
        'project_credential_view',
        'project_credential_add',
        'project_credential_edit',
        'project_credential_delete',
        'project_credential_history',
        'project_brand_edit',
        'project_chat_access',
        'project_client_chat_access',
        'project_history_view',
        'performance_view_all',

        // ================= CLIENT PORTAL VISIBILITY =================
        'client_view_deliverables',
        'client_view_modules',
        'client_view_testcases',
        'client_view_branding',
        'client_view_performance',
        'client_view_tasks',
        'client_view_meetings',
        'client_view_git',

        // ================= EMPLOYEES =================
        'employee_view',
        'employee_add',
        'employee_edit',
        'employee_delete',
        'all_employee_view',

        // ================= CLIENTS =================
        'client_show',
        'client_add',
        'client_edit',
        'client_delete',
        'all_client_view',

        // ================= TICKETS =================
        'ticket_show',
        'ticket_add',
        'ticket_edit',
        'ticket_delete',
        'all_ticket_view',

        // ================= TASKS =================
        'task_show',
        'task_add',
        'task_edit',
        'task_delete',
        'task_assign',
        'all_task_view',

        // ================= MEETINGS =================
        'meeting_show',
        'meeting_add',
        'meeting_edit',
        'meeting_delete',
        'meeting_status_change',
        'all_meeting_view',
        'meeting_calendar_manage',
        'meeting_minutes_view',
        'meeting_minutes_manage',

        // ================= TIMESHEETS =================
        'timesheet_show',
        'timesheet_add',
        'timesheet_edit',
        'timesheet_delete',
        'all_timesheet_view',

        // ================= OPPORTUNITY =================
        'opportunity_show',
        'all_opportunity_view',

        // ================= TESTING =================
        'testing_show',
        'testing_add',
        'testing_edit',
        'testing_delete',
        'all_testing_view',

        // ================= QUOTATION =================
        'quotation_view',
        'quotation_add',
        'quotation_edit',
        'quotation_delete',
        'all_quotation_view',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function auth()
    {
        return $this->belongsTo(User::class, 'auth_id');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }
}
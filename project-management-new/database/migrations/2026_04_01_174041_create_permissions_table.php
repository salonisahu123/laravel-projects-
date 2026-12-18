<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('auth_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();

            
            $table->integer('dash_show')->default(1);

            $table->integer('lead_show')->default(1);
            $table->integer('lead_add')->default(1);
            $table->integer('lead_edit')->default(1);
            $table->integer('lead_delete')->default(1);
            $table->integer('all_lead_view')->default(1);

            // Lead Status
            $table->integer('lead_status_show')->default(1);
            $table->integer('lead_status_add')->default(1);
            $table->integer('lead_status_edit')->default(1);
            $table->integer('lead_status_delete')->default(1);
            $table->integer('lead_status_change')->default(1);
            $table->integer('all_lead_status_view')->default(1);

            // Lead Source
            $table->integer('lead_source_show')->default(1);
            $table->integer('lead_source_add')->default(1);
            $table->integer('lead_source_edit')->default(1);
            $table->integer('lead_source_delete')->default(1);
            $table->integer('all_lead_source_view')->default(1);

            // Roles
            $table->integer('role_show')->default(1);
            $table->integer('role_add')->default(1);
            $table->integer('role_edit')->default(1);
            $table->integer('role_delete')->default(1);
            $table->integer('all_role_view')->default(1);

            // Permissions
            $table->integer('permission_show')->default(1);
            $table->integer('permission_add')->default(1);
            $table->integer('permission_edit')->default(1);
            $table->integer('permission_delete')->default(1);
            $table->integer('all_permission_view')->default(1);

            // Projects
            $table->integer('project_show')->default(1);
            $table->integer('project_add')->default(1);
            $table->integer('project_edit')->default(1);
            $table->integer('project_delete')->default(1);
            $table->integer('project_status_change')->default(1);
            $table->integer('all_project_view')->default(1);

            // Employees
            $table->integer('employee_view')->default(1);
            $table->integer('employee_add')->default(1);
            $table->integer('employee_edit')->default(1);
            $table->integer('employee_delete')->default(1);
            $table->integer('all_employee_view')->default(1);

            // Clients
            $table->integer('client_show')->default(1);
            $table->integer('client_add')->default(1);
            $table->integer('client_edit')->default(1);
            $table->integer('client_delete')->default(1);
            $table->integer('all_client_view')->default(1);

            // Tickets
            $table->integer('ticket_show')->default(1);
            $table->integer('ticket_add')->default(1);
            $table->integer('ticket_edit')->default(1);
            $table->integer('ticket_delete')->default(1);
            $table->integer('all_ticket_view')->default(1);

            // Tasks
            $table->integer('task_show')->default(1);
            $table->integer('task_add')->default(1);
            $table->integer('task_edit')->default(1);
            $table->integer('task_delete')->default(1);
            $table->integer('all_task_view')->default(1);

            // Meetings
            $table->integer('meeting_show')->default(1);
            $table->integer('meeting_add')->default(1);
            $table->integer('meeting_edit')->default(1);
            $table->integer('meeting_delete')->default(1);
            $table->integer('meeting_status_change')->default(1);
            $table->integer('all_meeting_view')->default(1);

            // Timesheet
            $table->integer('timesheet_show')->default(1);
            $table->integer('timesheet_add')->default(1);
            $table->integer('timesheet_edit')->default(1);
            $table->integer('timesheet_delete')->default(1);
            $table->integer('all_timesheet_view')->default(1);

            // Opportunity
            $table->integer('opportunity_show')->default(1);
            $table->integer('all_opportunity_view')->default(1);

            // Testing
            $table->integer('testing_show')->default(1);
            $table->integer('testing_add')->default(1);
            $table->integer('testing_edit')->default(1);
            $table->integer('testing_delete')->default(1);
            $table->integer('all_testing_view')->default(1);

            // Quotation
            $table->integer('quotation_view')->default(1);
            $table->integer('quotation_add')->default(1);
            $table->integer('quotation_edit')->default(1);
            $table->integer('quotation_delete')->default(1);
            $table->integer('all_quotation_view')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
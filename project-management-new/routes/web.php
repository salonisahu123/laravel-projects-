<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadStatusController;
use App\Http\Controllers\LeadSourceController;
use App\Http\Controllers\LeadConvertedController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectWorkspaceController;
use App\Http\Controllers\ProjectPlanningHubController;
use App\Http\Controllers\ProjectChatHubController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicTicketController;
use App\Http\Controllers\ActivityController;

/* =========================================================
   🔹 PUBLIC LANDING & CLIENT SUPPORT TICKETS
========================================================= */
Route::get('/', [PublicTicketController::class, 'landing'])->name('landing');
Route::post('/support/ticket/submit', [PublicTicketController::class, 'submitTicket'])->name('public.ticket.submit');
Route::post('/support/ticket/search', [PublicTicketController::class, 'searchTicket'])->name('public.ticket.search');
Route::get('/support/ticket/{ticket_id}', [PublicTicketController::class, 'trackTicket'])->name('public.ticket.view');
Route::post('/support/ticket/{ticket_id}/reply', [PublicTicketController::class, 'replyTicket'])->name('public.ticket.reply');

/* =========================================================
   🔹 GUEST ROUTES (LOGIN / FORGOT PASSWORD)
========================================================= */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.form');
    Route::post('/reset-password-request', [ForgotPasswordController::class, 'update'])->name('password.reset.submit');
});




/* =========================================================
   🔹 AUTH ROUTES (AFTER LOGIN)
========================================================= */
Route::middleware(['auth'])->group(function () {

    /* ================= DASHBOARD ================= */
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/analytics', [HomeController::class, 'analytics'])->name('dashboard.analytics');


    /* ================= PROFILE ================= */
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');

    Route::get('/change-password', [ChangePasswordController::class, 'show'])->name('change_password.form');
    Route::post('/change-password', [ChangePasswordController::class, 'update'])->name('password.update');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /* ================= MULTI-TENANT SWITCHER ================= */
    Route::post('/tenant/switch', [TenantController::class, 'switchCompany'])->name('tenant.switch');


    /* ================= BASIC MODULES ================= */
    Route::get('/companies/{company}/modules', [CompanyController::class, 'manageModules'])->name('companies.modules');
    Route::post('/companies/{company}/modules', [CompanyController::class, 'updateModules'])->name('companies.modules.update');
    Route::resource('companies', CompanyController::class);

    Route::middleware('module:roles_permissions')->group(function () {
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
    });

    Route::middleware('module:departments')->group(function () {
        Route::resource('departments', DepartmentController::class)->except(['show']);
    });

    Route::middleware('module:teams')->group(function () {
        Route::resource('teams', TeamController::class);
    });

    Route::middleware('module:employees')->group(function () {
        Route::get('/employees/sample-import', [EmployeeController::class, 'sampleImport'])->name('employees.sample-import');
        Route::post('/employees/import', [EmployeeController::class, 'import'])->name('employees.import');
        Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
        Route::get('/employees/{employee}/activities', [EmployeeController::class, 'getActivities'])->name('employees.activities');
        Route::get('/employees/{employee}/activities/export', [EmployeeController::class, 'exportActivities'])->name('employees.activities.export');
        Route::resource('employees', EmployeeController::class);
    });

    Route::middleware('module:clients')->group(function () {
        Route::get('/clients/sample-import', [ClientController::class, 'sampleImport'])->name('clients.sample-import');
        Route::post('/clients/import', [ClientController::class, 'import'])->name('clients.import');
        Route::get('/clients/export', [ClientController::class, 'export'])->name('clients.export');
        Route::post('/clients/{id}/documents', [ClientController::class, 'uploadDocument'])->name('clients.documents.store');
        Route::delete('/clients/documents/{docId}', [ClientController::class, 'deleteDocument'])->name('clients.documents.destroy');
        Route::get('/clients/{id}/documents/list', [ClientController::class, 'getDocumentsJson'])->name('clients.documents.list');
        Route::post('/clients/documents/{id}/share-to-chat', [ClientController::class, 'shareDocumentToChat'])->name('clients.documents.share-to-chat');
        Route::get('/clients/documents/all-json', [ClientController::class, 'getAllDocumentsJson'])->name('clients.documents.all-json');
        Route::get('/clients/project-members/{projectId}', [ClientController::class, 'getProjectMembersJson'])->name('clients.project-members');
        Route::resource('clients', ClientController::class);
    });    


    /* ================= PROJECT PLANNING ================= */
    Route::middleware('module:planning')->group(function () {
        Route::get('/projects-planning', [ProjectPlanningHubController::class, 'index'])->name('projects.planning.index');
        Route::get('/projects-planning/data', [ProjectPlanningHubController::class, 'data'])->name('projects.planning.data');
    });

    /* ================= PROJECT MODULE & WORKSPACE ================= */
    Route::middleware('module:projects')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::post('/projects/{project}/update-status', [ProjectController::class, 'updateStatus'])->name('projects.updateStatus');

        /* Project Workspace & Inner Features */
        Route::get('/projects/{project}/workspace', [ProjectWorkspaceController::class, 'workspace'])->name('projects.workspace');

        // Digital Marketing Monthly / Weekly Plans
        Route::post('/projects/{project}/plans', [ProjectWorkspaceController::class, 'storePlan'])->name('projects.plans.store');
        Route::put('/projects/{project}/plans/{plan}', [ProjectWorkspaceController::class, 'updatePlan'])->name('projects.plans.update');
        Route::delete('/projects/{project}/plans/{plan}', [ProjectWorkspaceController::class, 'destroyPlan'])->name('projects.plans.destroy');

        // Digital Marketing: Social Media Accounts, Daily Page Growth & Post-Level Insights
        Route::post('/projects/{project}/social-accounts', [ProjectWorkspaceController::class, 'storeSocialAccount'])->name('projects.social-accounts.store');
        Route::put('/projects/{project}/social-accounts/{account}', [ProjectWorkspaceController::class, 'updateSocialAccount'])->name('projects.social-accounts.update');
        Route::delete('/projects/{project}/social-accounts/{account}', [ProjectWorkspaceController::class, 'destroySocialAccount'])->name('projects.social-accounts.destroy');
        Route::post('/projects/{project}/social-page-logs', [ProjectWorkspaceController::class, 'storeSocialPageLog'])->name('projects.social-page-logs.store');
        Route::delete('/projects/{project}/social-page-logs/{log}', [ProjectWorkspaceController::class, 'destroySocialPageLog'])->name('projects.social-page-logs.destroy');
        Route::post('/projects/{project}/deliverables/{deliverable}/insights', [ProjectWorkspaceController::class, 'storePostInsights'])->name('projects.deliverables.insights');

        // Deliverables (DM Posters/Videos, HR Tasks, Other) + Upload + Client Review + 1-Click Assign
        Route::post('/projects/{project}/deliverables', [ProjectWorkspaceController::class, 'storeDeliverable'])->name('projects.deliverables.store');
        Route::put('/projects/{project}/deliverables/{deliverable}', [ProjectWorkspaceController::class, 'updateDeliverable'])->name('projects.deliverables.update');
        Route::delete('/projects/{project}/deliverables/{deliverable}', [ProjectWorkspaceController::class, 'destroyDeliverable'])->name('projects.deliverables.destroy');
        Route::post('/projects/{project}/deliverables/{deliverable}/assign', [ProjectWorkspaceController::class, 'assignDeliverableTask'])->name('projects.deliverables.assign');
        Route::post('/projects/{project}/deliverables/{deliverable}/upload', [ProjectWorkspaceController::class, 'uploadDeliverable'])->name('projects.deliverables.upload');
        Route::post('/projects/{project}/deliverables/{deliverable}/review', [ProjectWorkspaceController::class, 'reviewDeliverable'])->name('projects.deliverables.review');

        // Development Modules / Functionalities
        Route::post('/projects/{project}/modules', [ProjectWorkspaceController::class, 'storeDevModule'])->name('projects.modules.store');
        Route::put('/projects/{project}/modules/{module}', [ProjectWorkspaceController::class, 'updateDevModule'])->name('projects.modules.update');
        Route::delete('/projects/{project}/modules/{module}', [ProjectWorkspaceController::class, 'destroyDevModule'])->name('projects.modules.destroy');
        Route::post('/projects/{project}/modules/{module}/assign', [ProjectWorkspaceController::class, 'assignDevModuleTask'])->name('projects.modules.assign');

        // Development Module-wise Test Cases
        Route::post('/projects/{project}/test-cases', [ProjectWorkspaceController::class, 'storeTestCase'])->name('projects.testcases.store');
        Route::put('/projects/{project}/test-cases/{testCase}', [ProjectWorkspaceController::class, 'updateTestCase'])->name('projects.testcases.update');
        Route::delete('/projects/{project}/test-cases/{testCase}', [ProjectWorkspaceController::class, 'destroyTestCase'])->name('projects.testcases.destroy');

        // Mobile Application Screens, Functionalities & Required APIs
        Route::post('/projects/{project}/mobile-screens', [ProjectWorkspaceController::class, 'storeMobileScreen'])->name('projects.mobilescreens.store');
        Route::put('/projects/{project}/mobile-screens/{screen}', [ProjectWorkspaceController::class, 'updateMobileScreen'])->name('projects.mobilescreens.update');
        Route::delete('/projects/{project}/mobile-screens/{screen}', [ProjectWorkspaceController::class, 'destroyMobileScreen'])->name('projects.mobilescreens.destroy');
        Route::post('/projects/{project}/mobile-screens/{screen}/assign', [ProjectWorkspaceController::class, 'assignMobileScreenTask'])->name('projects.mobilescreens.assign');

        // Development Project Git Repository Links & Code Push History
        Route::post('/projects/{project}/git/repos', [ProjectWorkspaceController::class, 'updateGitRepos'])->name('projects.git.repos.update');
        Route::post('/projects/{project}/git/logs', [ProjectWorkspaceController::class, 'storeGitLog'])->name('projects.git.logs.store');
        Route::put('/projects/{project}/git/logs/{gitLog}', [ProjectWorkspaceController::class, 'updateGitLog'])->name('projects.git.logs.update');
        Route::delete('/projects/{project}/git/logs/{gitLog}', [ProjectWorkspaceController::class, 'destroyGitLog'])->name('projects.git.logs.destroy');

        // Project Brand Kit (Logo, Color Palette, Guidelines) & WhatsApp-Style Team Chat
        Route::post('/projects/{project}/branding', [ProjectWorkspaceController::class, 'updateBranding'])->name('projects.branding.update');
        Route::get('/projects/{project}/chat/messages', [ProjectWorkspaceController::class, 'fetchChatMessages'])->name('projects.chat.messages');
        Route::post('/projects/{project}/chat/send', [ProjectWorkspaceController::class, 'sendChatMessage'])->name('projects.chat.send');
        Route::get('/projects/{project}/chat/file/{message}', [ProjectWorkspaceController::class, 'serveChatFile'])->name('projects.chat.file');
        Route::get('/projects/{project}/chat/preview/{message}', [ProjectWorkspaceController::class, 'previewChatDocument'])->name('projects.chat.preview');
        Route::get('/projects/{project}/chat/messages/{message}/info', [ProjectWorkspaceController::class, 'messageInfo'])->name('projects.chat.info');
        Route::delete('/projects/{project}/chat/messages/{message}', [ProjectWorkspaceController::class, 'deleteChatMessage'])->name('projects.chat.delete');
        Route::post('/projects/{project}/chat/messages/{message}/forward', [ProjectWorkspaceController::class, 'forwardChatMessage'])->name('projects.chat.forward');
        Route::post('/projects/{project}/client-chat-members', [ProjectWorkspaceController::class, 'updateClientChatMembers'])->name('projects.client-chat-members.update');

        // Centralized Project Credentials Vault (Encrypted + Password Change History + Role Permissions)
        Route::post('/projects/{project}/credentials', [ProjectWorkspaceController::class, 'storeCredential'])->name('projects.credentials.store');
        Route::put('/projects/{project}/credentials/{credential}', [ProjectWorkspaceController::class, 'updateCredential'])->name('projects.credentials.update');
        Route::delete('/projects/{project}/credentials/{credential}', [ProjectWorkspaceController::class, 'destroyCredential'])->name('projects.credentials.destroy');
    });

    /* ================= CENTRALIZED CHATS HUB (PROJECTS + TICKETS WHATSAPP-STYLE) ================= */
    Route::middleware('module:chats')->group(function () {
        Route::get('/project-chats', [ProjectChatHubController::class, 'index'])->name('project-chats.index');
        Route::get('/project-chats/summary', [ProjectChatHubController::class, 'summary'])->name('project-chats.summary');
        Route::get('/project-chats/unread-count', [ProjectChatHubController::class, 'unreadCount'])->name('project-chats.unreadCount');
        Route::get('/chats/tickets/{ticket}/messages', [ProjectChatHubController::class, 'fetchTicketMessages'])->name('chats.tickets.messages');
        Route::post('/chats/tickets/{ticket}/send', [ProjectChatHubController::class, 'sendTicketMessage'])->name('chats.tickets.send');
    });

    /* ================= PERFORMANCE ANALYTICS ================= */
    Route::middleware('module:performance')->group(function () {
        Route::get('/performance', [PerformanceController::class, 'index'])->name('performance.index');
    });

    /* ================= TASK MODULE ================= */
    Route::middleware('module:tasks')->group(function () {
        Route::get('/tasks/fetch', [TaskController::class, 'fetchTasks'])->name('tasks.fetch');
        Route::resource('tasks', TaskController::class);
        Route::post('task/update-status/{task}', [TaskController::class, 'updateStatus'])->name('task.updateStatus');
        Route::get('/kanban_board', [TaskController::class, 'kanban_board'])->name('kanban_board');
    });

    /* ================= TIMESHEET ================= */
    Route::middleware('module:timesheets')->group(function () {
        Route::get('timesheet/{id}', [TimesheetController::class, 'show'])->name('timesheet.show');
        Route::get('/timefetch', [TimesheetController::class, 'fetch'])->name('timefetch');
        Route::get('/timefetch-events', [TimesheetController::class, 'fetchEvents'])->name('timefetch-events');
        Route::get('/timefetch-summary', [TimesheetController::class, 'fetchSummary'])->name('timefetch-summary');
        Route::post('timesheet', [TimesheetController::class, 'store'])->name('timesheet.store');
        Route::put('timesheet/{id}', [TimesheetController::class, 'update'])->name('timesheet.update');
        Route::delete('timesheet/{id}', [TimesheetController::class, 'destroy'])->name('timesheet.destroy');
        Route::post('/timesheet/auto-sync', [TimesheetController::class, 'autoSync'])->name('timesheet.auto-sync');
        Route::get('/timesheet/api/employee-projects/{employeeId}', [TimesheetController::class, 'getEmployeeProjects'])->name('timesheet.api.employee-projects');
        Route::get('/timesheet/api/employee-tasks/{employeeId}', [TimesheetController::class, 'getEmployeeTasks'])->name('timesheet.api.employee-tasks');
        Route::get('timesheet', [TimesheetController::class, 'index'])->name('timesheet.index');
        Route::get('gettimesheetdata', [TimesheetController::class, 'getData'])->name('gettimesheetdata');
    });

    /* ================= MEETINGS ================= */
    Route::middleware('module:meetings')->group(function () {
        Route::get('/meetings-data', [MeetingController::class, 'fetchMeetings']);
        Route::get('/users/list', [MeetingController::class, 'fetchUsersList']);
        Route::get('/lead/list', [MeetingController::class, 'fetchLeadList']);
        Route::get('/meetings-projects-list', [MeetingController::class, 'fetchProjectList'])->name('meetings.projects.list');
        Route::post('meetings/update-status/{id}', [MeetingController::class, 'updateStatus']);
        Route::get('/meetings/{meeting}/minutes', [MeetingController::class, 'getMinutes'])->name('meetings.minutes.get');
        Route::post('/meetings/{meeting}/minutes', [MeetingController::class, 'saveMinutes'])->name('meetings.minutes.save');
        Route::resource('meetings', MeetingController::class);
    });

    /* ================= LEADS ================= */
    Route::middleware('module:leads')->group(function () {
        Route::resource('leads', LeadController::class);
        Route::resource('admin-leads', LeadController::class);
        Route::resource('lead-statuses', LeadStatusController::class);
        Route::resource('lead-sources', LeadSourceController::class);
        Route::resource('lead-converted', LeadConvertedController::class);
        Route::resource('lead_quotations', LeadConvertedController::class);
        Route::post('/admin/leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('admin-leads.update-status');
        Route::post('/admin/leads/{lead}/negotiation-more', [LeadController::class, 'storeNegotiation'])->name('negotiations.store');
        Route::get('/leads/{id}/quotation', [LeadController::class, 'downloadQuotation'])->name('leads.quotation');
    });

    /* ================= QUOTATION ================= */
    Route::middleware('module:quotations')->group(function () {
        Route::resource('quotations', QuotationController::class);
        Route::post('quotations/calculate-gst', [QuotationController::class, 'calculateGst'])->name('quotations.calculateGst');
        Route::get('quotations/{id}/download', [QuotationController::class, 'download'])->name('quotations.download');
        Route::post('quotations/{id}/status', [QuotationController::class, 'updateStatus'])->name('quotations.updateStatus');
    });

    /* ================= TICKETS ================= */
    Route::middleware('module:tickets')->group(function () {
        Route::resource('ticket', TicketController::class);
        Route::post('/tickets/{id}/feedback', [TicketController::class, 'storeFeedback'])->name('tickets.storeFeedback');
        Route::get('/tickets/download/{filename}', [TicketController::class, 'downloadAttachment'])->name('tickets.downloadAttachment');
        Route::post('/ticket/update-status/{id}', [TicketController::class, 'updateStatus']);
        Route::get('/get-users/{type}', [TicketController::class, 'getUsers']);
        Route::post('/ticket/assignment', [TicketController::class, 'assign']);
        Route::get('/get-client-projects', [TicketController::class, 'getClientProjects']);
        Route::get('/get-assign-data', [TicketController::class, 'getAssignData']);
        Route::get('/get-departments', [TicketController::class, 'getDepartments']);
    });

    /* ================= TESTING & QA MANAGEMENT ================= */
    Route::middleware('module:testings')->group(function () {
        Route::get('/testings/report', [TestingController::class, 'report'])->name('testings.report');
        Route::get('/testings/api/modules/{projectId}', [TestingController::class, 'getModulesByProject'])->name('testings.api.modules');
        Route::post('/testings/api/modules/store', [TestingController::class, 'storeModule'])->name('testings.api.modules.store');
        Route::post('/testings/{id}/execute', [TestingController::class, 'execute'])->name('testings.execute');
        Route::resource('testings', TestingController::class);
    });


    /* ================= EXTRA (OLD SYSTEM) ================= */
    Route::get('/deal-status-data', [HomeController::class, 'getDealStatusData'])->name('deal.status.data');
    
        /* ================= NOTIFICATIONS ================= */

    Route::get('/notifications/generate', [NotificationController::class, 'generateFollowupNotifications'])
        ->name('notifications.generate');

    Route::get('/notifications/list', [NotificationController::class, 'getNotifications'])
        ->name('notifications.list');

    Route::post('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

    Route::post('/notifications/fcm-token', [NotificationController::class, 'registerFcmToken'])
        ->name('notifications.fcm.register');

    Route::delete('/notifications/fcm-token', [NotificationController::class, 'removeFcmToken'])
        ->name('notifications.fcm.remove');

    Route::get('/session/keep-alive', [NotificationController::class, 'keepAlive'])
        ->name('session.keepAlive');

    /* ================= ACTIVITY LOGS & DB SPACE MANAGER ================= */
    Route::get('/activity-logs', [ActivityController::class, 'index'])->name('activities.index');
    Route::delete('/activity-logs/{id}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    Route::post('/activity-logs/bulk-delete', [ActivityController::class, 'bulkDestroy'])->name('activities.bulk-destroy');
    Route::post('/activity-logs/purge-preview', [ActivityController::class, 'purgePreview'])->name('activities.purge-preview');
    Route::post('/activity-logs/purge', [ActivityController::class, 'purge'])->name('activities.purge');

});
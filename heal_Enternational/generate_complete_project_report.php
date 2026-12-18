<?php

/**
 * Heal International - Complete Inception-to-Date Work Report Generator
 * Built with PhpSpreadsheet for 100% Microsoft Excel / OneDrive / Excel Online compatibility.
 * Period: 26/05/2026 - 15/12/2026
 */

$autoloadCandidates = [
    __DIR__ . '/vendor/autoload.php',
    'C:/laragon/www/runtime/vendor/autoload.php',
    'C:/laragon/www/toupha21/vendor/autoload.php',
];

foreach ($autoloadCandidates as $candidate) {
    if (file_exists($candidate)) {
        require_once $candidate;
        if (class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            break;
        }
    }
}

if (!class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
    fwrite(STDERR, "PhpSpreadsheet not found.\n");
    exit(1);
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$reportsDir = __DIR__ . '/public/reports';
if (!is_dir($reportsDir)) {
    mkdir($reportsDir, 0777, true);
}

$tasks = [
    [
        1,
        '26-05-2026',
        'Heal International',
        'Authentication & Core Bootstrap',
        'Laravel 12 Bootstrap, Multi-Role Users, Cache & Queue Setup',
        'Auth / Core',
        'Heal International Environmental Compliance ERP ke liye Laravel 12 project bootstrap kiya gaya. Multi-role users schema (super_admin, admin, consultant, client), database cache, job queues, admin login/logout, password recovery aur user profile portal build kiya gaya.',
        'Created users, cache, jobs migrations; User model (JWTSubject + custom getAuthPassword), AuthController (login, loginCheck, logout, profile, profileUpdate) aur auth Blade views.',
        "database/migrations/0001_01_01_000000_create_users_table.php\ndatabase/migrations/0001_01_01_000001_create_cache_table.php\ndatabase/migrations/0001_01_01_000002_create_jobs_table.php\napp/Models/User.php\napp/Http/Controllers/Admin/AuthController.php\nresources/views/admin/auth/login.blade.php\nresources/views/admin/auth/profile.blade.php",
        'Completed'
    ],
    [
        2,
        '26-05-2026',
        'Heal International',
        'Client & Company Master',
        'Client Onboarding & Industrial Companies Association Module',
        'CRM / Master Data',
        'Industrial clients aur unki associated companies ka master CRUD module develop kiya gaya jisme CIN, GSTIN, address, district, state, industry type aur contact person details track hoti hain.',
        'Implemented companies migration with unique client_user_id, CIN & GSTIN; Company model, ClientController (index, create, store, show, edit, update, destroy, toggleStatus) aur client tabbed views.',
        "database/migrations/2026_05_26_090521_create_companies_table.php\napp/Models/Company.php\napp/Http/Controllers/Admin/ClientController.php\nresources/views/admin/clients/index.blade.php\nresources/views/admin/clients/show.blade.php\nresources/views/admin/clients/partials/",
        'Completed'
    ],
    [
        3,
        '26-05-2026',
        'Heal International',
        'Project Lifecycle Engine',
        'CTE, CTO & EC Environmental Clearance Project Core',
        'Core / Projects',
        'Consent to Establish (CTE), Consent to Operate (CTO) aur Environmental Clearance (EC) projects ko onboard aur manage karne ka core module create kiya with Parivesh/MPPCB application IDs, expected completion date aur staff JSON assignment.',
        'Created projects migration, Project model (company, client, documents, messages, auditLogs relations), ProjectController (index, create, store, show, edit, update, destroy, getClientCompanies) aur project views.',
        "database/migrations/2026_05_26_091025_create_projects_table.php\napp/Models/Project.php\napp/Http/Controllers/Admin/ProjectController.php\nresources/views/admin/projects/index.blade.php\nresources/views/admin/projects/create.blade.php\nresources/views/admin/projects/show.blade.php",
        'Completed'
    ],
    [
        4,
        '26-05-2026',
        'Heal International',
        'Document Management',
        'Compliance Document Repository, Verification & Rejection Workflow',
        'Documents / Review',
        'Project compliance documents (DPR, KML/KMZ, toposheet, land lease, NOCs) ke liye upload, verify, reject with remarks, re-upload, ZIP bulk download aur version tracking module build kiya gaya.',
        'Created documents migration, Document model, DocumentController (index, verify, reject, reupload, downloadZip, uploadOnBehalfPage, uploadOnBehalfStore, clientDocuments) aur document filter/modal partials.',
        "database/migrations/2026_05_26_091237_create_documents_table.php\napp/Models/Document.php\napp/Http/Controllers/Admin/DocumentController.php\nresources/views/admin/documents/index.blade.php\nresources/views/admin/documents/partials/",
        'Completed'
    ],
    [
        5,
        '26-05-2026',
        'Heal International',
        'Portal Credentials Vault',
        'Encrypted Government Compliance Portal Credentials Manager',
        'Security / Vault',
        'PARIVESH, MPPCB XGN aur MoEFCC portals ke client login credentials ko securely store, update, reveal aur delete karne ka encrypted credentials vault develop kiya gaya.',
        'Created portal_credentials migration, PortalCredential model, PortalCredentialController (store, update, reveal, destroy) aur project credentials tab partial.',
        "database/migrations/2026_05_26_091500_create_portal_credentials_table.php\napp/Models/PortalCredential.php\napp/Http/Controllers/Admin/PortalCredentialController.php\nresources/views/admin/projects/partials/credentials.blade.php",
        'Completed'
    ],
    [
        6,
        '26-05-2026',
        'Heal International',
        'Regulatory Forms & Tasks',
        'Statutory Form Data Storage & Internal Staff Task Management',
        'Forms & Tasks',
        'Government statutory application forms ka JSON/relational payload store karne ke liye form_data module aur internal team tasks (inspection, sampling, drafting) assign/track karne ke liye Task Management CRUD build kiya.',
        'Created form_data and tasks migrations; FormData & Task models; TaskController (index, create, store, edit, update, show, changeStatus, destroy) aur task views.',
        "database/migrations/2026_05_26_091707_create_form_data_table.php\ndatabase/migrations/2026_05_26_091855_create_tasks_table.php\napp/Models/FormData.php\napp/Models/Task.php\napp/Http/Controllers/Admin/TaskController.php\nresources/views/admin/tasks/",
        'Completed'
    ],
    [
        7,
        '26-05-2026',
        'Heal International',
        'Messaging & Notifications',
        'Project Chat, System Auto-Messages & Notification Engine',
        'Communications',
        'Client aur staff ke beech project-wise chat interface (text + file attachments + user/system message types) aur real-time user notifications (in-app, SMS/email flags) implement kiye gaye.',
        'Created messages and notifications migrations; Message & Notification models; Admin\\MessageController@store, SystemMessageService@create aur chat UI partials.',
        "database/migrations/2026_05_26_092057_create_messages_table.php\ndatabase/migrations/2026_05_26_092547_create_notifications_table.php\napp/Models/Message.php\napp/Models/Notification.php\napp/Http/Controllers/Admin/MessageController.php\napp/Services/SystemMessageService.php\nresources/views/admin/projects/partials/messages.blade.php",
        'Completed'
    ],
    [
        8,
        '26-05-2026',
        'Heal International',
        'Audit Logs & Roles',
        'Forensic Audit Logging, Activity Stream & Roles Master',
        'Security / Audit',
        'System ke har critical action (login, message, stage transition, document verify, project reopen) ko IP address, user agent, old/new JSON values ke sath audit_logs aur activities tables me record kiya gaya.',
        'Created audit_logs, activities & roles migrations; AuditLog, Activity, Role models; AuditLogController@index & RoleController CRUD.',
        "database/migrations/2026_05_26_092753_create_audit_logs_table.php\ndatabase/migrations/2026_05_26_165631_create_activities_table.php\ndatabase/migrations/2026_05_26_170602_create_roles_table.php\napp/Models/AuditLog.php\napp/Models/Activity.php\napp/Models/Role.php\napp/Http/Controllers/Admin/AuditLogController.php\napp/Http/Controllers/Admin/RoleController.php",
        'Completed'
    ],
    [
        9,
        '28-05-2026',
        'Heal International',
        'OTP Security & RBAC',
        'OTP Verification, Account Lockout & Granular Permissions Matrix',
        'Security / RBAC',
        'Users table me OTP login/forgot-password columns add kiye gaye aur module-wise granular permissions matrix (view_all, view_own, create, edit, delete, etc.) + CheckPermission middleware enforce kiya gaya.',
        'Added otp & otp_expires_at columns; created permissions migration, Permission model, PermissionHelper::hasPermission/deny, CheckPermission middleware & PermissionController.',
        "database/migrations/2026_05_28_102339_add_otp_columns_to_users_table.php\ndatabase/migrations/2026_05_28_113005_create_permissions_table.php\napp/Models/Permission.php\napp/Helpers/PermissionHelper.php\napp/Http/Middleware/CheckPermission.php\napp/Http/Controllers/Admin/PermissionController.php\nresources/views/admin/auth/verify-otp.blade.php",
        'Completed'
    ],
    [
        10,
        '29-05-2026',
        'Heal International',
        '9-Stage Workflow & Roles',
        'Environmental Stages Master, Stage Validation & Role FK Normalization',
        'Workflow / DB',
        '9-stage environmental clearance lifecycle (Client Onboarded se Approved/Rejected tak) ke liye stages table & ProjectStageService rules (80% mandatory docs, 100% verification, query response checks) build kiye aur users.role ko role_id FK me migrate kiya.',
        'Updated permissions schema, created stages migration, migrated users.role to users.role_id FK (SQLite + MySQL compatible), built Stage & ProjectStageLog models and ProjectStageService.',
        "database/migrations/2026_05_29_105219_update_permissions_table.php\ndatabase/migrations/2026_05_29_105508_change_permissions_column_position.php\ndatabase/migrations/2026_05_29_150755_create_stages_table.php\ndatabase/migrations/2026_05_29_211717_update_users_table_add_role_id.php\napp/Models/Stage.php\napp/Models/ProjectStageLog.php\napp/Services/ProjectStageService.php",
        'Completed'
    ],
    [
        11,
        '30-05-2026',
        'Heal International',
        'Project Categories & Staff',
        'Project Document Mapping, Categories, Status, Stage FK & Staff CRUD',
        'Core / Staff',
        'Projects table me document_id, status aur stage_id foreign key link kiya gaya; project_documents & project_categories tables add ki gayi aur internal consultants/staff manage karne ke liye StaffController build hua.',
        'Executed 6 schema migrations on project_documents, project_categories & projects; built ProjectCategory model, StaffController (index, create, store, show, edit, update, destroy, toggleStatus) & staff views.',
        "database/migrations/2026_05_30_105305_create_project_documents_table.php\ndatabase/migrations/2026_05_30_105630_add_document_id_to_projects_table.php\ndatabase/migrations/2026_05_30_110259_add_status_to_projects_table.php\ndatabase/migrations/2026_05_30_121906_create_project_categories_table.php\ndatabase/migrations/2026_05_30_132523_add_stage_id_to_projects_table.php\ndatabase/migrations/2026_05_30_132724_add_foreign_key_to_stage_id_in_projects_table.php\napp/Models/ProjectCategory.php\napp/Http/Controllers/Admin/StaffController.php",
        'Completed'
    ],
    [
        12,
        '01-06-2026',
        'Heal International',
        'JWT & Token Auth API',
        'Client/Staff Mobile Auth APIs, OTP Login & Refresh Token Rotation',
        'API / Security',
        'Mobile & web clients ke liye /api/v1/auth/* endpoints develop kiye gaye jisme client mobile+password OTP flow, staff login + OTP 2FA, failed-login lockout auto-unlock, JWT access tokens aur RefreshToken rotation shaamil hain.',
        'Created personal_access_tokens and refresh_tokens migrations; RefreshToken model; AuthApiController (sendOtp, verifyOtp, staffLogin, verifyStaffOtp, refresh, logout, forgotPassword, resetPassword).',
        "database/migrations/2026_06_01_103314_create_personal_access_tokens_table.php\ndatabase/migrations/2026_06_01_112427_create_refresh_tokens_table.php\napp/Models/RefreshToken.php\napp/Http/Controllers/Api/AuthApiController.php\nroutes/api.php",
        'Completed'
    ],
    [
        13,
        '05-06-2026',
        'Heal International',
        'Client & Staff REST APIs',
        'Client Self-Service (/v1/clients/me), Documents, Lock Guard & Notifications API',
        'API / Mobile',
        'JWT-protected /v1/clients/me/* aur /v1/staff/* REST APIs build ki gayi: profile, project/stage status, document upload/reupload/verify/reject, ProjectLockHelper submission guard, queries, forms download, notification preferences & FCM token.',
        'Implemented ClientApiController, ProjectApiController, DocumentApiController, MessageApiController, NotificationApiController, NotificationPreference model & ProjectLockHelper.',
        "app/Http/Controllers/Api/ClientApiController.php\napp/Http/Controllers/Api/ProjectApiController.php\napp/Http/Controllers/Api/DocumentApiController.php\napp/Http/Controllers/Api/MessageApiController.php\napp/Http/Controllers/Api/NotificationApiController.php\napp/Models/NotificationPreference.php\napp/Helpers/ProjectLockHelper.php\nroutes/api.php",
        'Completed'
    ],
    [
        14,
        '12-06-2026',
        'Heal International',
        'Analytics & Async Mail',
        'Role-Scoped KPI Dashboard, Filters & Queued Project Creation Emails',
        'UI / Notifications',
        'DashboardController me role-scoped (view_all vs view_own) KPI counters, project_type/stage_id/date filters aur interactive chart datasets build kiye; sath hi project onboarding par async email dispatch job create kiya.',
        'DashboardController@index & markAsRead, SendProjectCreatedEmailJob (ShouldQueue), ProjectCreatedMail mailable & dashboard/email Blade views.',
        "app/Http/Controllers/Admin/DashboardController.php\napp/Jobs/SendProjectCreatedEmailJob.php\napp/Mail/ProjectCreatedMail.php\nresources/views/admin/dashboard/index.blade.php\nresources/views/admin/emails/project-created.blade.php",
        'Completed'
    ],
    [
        15,
        '18-06-2026',
        'Heal International',
        'Queries, Forms & PDFs',
        'Authority Queries Hub, Statutory Form PDF & Project Completion Reports',
        'Compliance / PDF',
        'MPPCB/MoEFCC EDS queries ke 4-step tracking (storeQuery, saveQueryStaffRemarks, submitQueryResponse, viewQuery), statutory forms PDF rendering (DomPDF) aur Project Completion Reports generation/print workflow develop kiya.',
        'Implemented ProjectQuery & ProjectCompletionReport models, CompletionReportController (index, show, printReport, generate), ProjectController form/query methods & DomPDF print templates.',
        "app/Models/ProjectQuery.php\napp/Models/ProjectCompletionReport.php\napp/Http/Controllers/Admin/CompletionReportController.php\nresources/views/admin/projects/partials/queries.blade.php\nresources/views/admin/projects/forms/print.blade.php\nresources/views/admin/completion-reports/index.blade.php\nresources/views/admin/completion-reports/print.blade.php",
        'Completed'
    ],
    [
        16,
        '29-06-2026',
        'Heal International',
        'Portal Sync & Automation',
        'Automated PARIVESH / MPSEIAA / MPPCB Sync Microservice & Scheduled Commands',
        'Integrations / Cron',
        'Government portals se application status auto-sync karne ke liye PortalStatusService, internal webhook APIs (/internal/portal-sync/*), secret token middleware, aur scheduled document reminder & portal sync Artisan commands build kiye.',
        'Created portal_status_sync_logs migration, PortalStatusSyncLog model, PortalStatusService, PortalSyncApiController, VerifyPortalSyncToken middleware & 3 Artisan commands.',
        "database/migrations/2026_06_29_162110_create_portal_status_sync_logs_table.php\napp/Models/PortalStatusSyncLog.php\napp/Services/PortalStatusService.php\napp/Http/Controllers/Api/PortalSyncApiController.php\napp/Http/Middleware/VerifyPortalSyncToken.php\napp/Console/Commands/SyncPortalStatuses.php\napp/Console/Commands/PortalStatusSync.php\napp/Console/Commands/ProjectDocumentReminder.php",
        'Completed'
    ],
    [
        17,
        '30-11-2026',
        'Heal International',
        'DevOps & Environment Fix',
        'Local Laragon DB Recovery & 500 Server Error Resolution',
        'DevOps / Bugfix',
        'Production DB credential mismatch (u532655452_heal_national access denied) se aa rahe 500 Server Error ko debug karke .env ko local Laragon MySQL (heal_enternational_db) par configure kiya aur sabhi Laravel caches purge kiye.',
        'Diagnosed storage/logs/laravel.log SQLSTATE[1045], updated .env (APP_ENV=local, APP_DEBUG=true, DB_HOST=127.0.0.1, DB_DATABASE=heal_enternational_db), cleared config/route/view caches.',
        ".env\nstorage/logs/laravel.log\nbootstrap/cache/",
        'Completed'
    ],
    [
        18,
        '30-11-2026',
        'Heal International',
        'Read Receipts Architecture',
        'Conversations, Participants & Message Read Receipts Schema & Models',
        'Database / Models',
        'Real-time conversation tracking aur per-user message read timestamps ke liye 4 migrations create aur execute ki gayi; Conversation::resolve() builder banaya jo conversation_id aur project_id dono ko seamlessly resolve karta hai.',
        'Created 4 migrations (conversations, messages.conversation_id, message_read_receipts, conversation_participants); built Conversation, MessageReadReceipt, ConversationParticipant models & updated Message/Project/User relations.',
        "database/migrations/2026_11_30_000001_create_conversations_table.php\ndatabase/migrations/2026_11_30_000002_add_conversation_id_to_messages_table.php\ndatabase/migrations/2026_11_30_000003_create_message_read_receipts_table.php\ndatabase/migrations/2026_11_30_000004_create_conversation_participants_table.php\napp/Models/Conversation.php\napp/Models/MessageReadReceipt.php\napp/Models/ConversationParticipant.php\napp/Models/Message.php",
        'Completed'
    ],
    [
        19,
        '30-11-2026',
        'Heal International',
        'Read Receipts REST APIs',
        '4 Conversation & Read-Receipt Endpoints with v1 Aliases & Live QA',
        'Backend / API',
        '4 required JWT-protected REST endpoints implement kiye: PATCH /api/messages/:messageId/read, PATCH /api/conversations/:conversationId/read, GET /api/conversations/:conversationId/messages (sent/seen status), aur GET /api/conversations/:conversationId/read-receipts (participant summary & timestamps).',
        'Built ConversationApiController (markMessageRead, markConversationRead, getMessages, getReadReceipts), registered standard + /api/v1 routes, wrote ConversationApiTest (10/10 passing, 31 assertions) & verified live on MySQL.',
        "app/Http/Controllers/Api/ConversationApiController.php\nroutes/api.php\ntests/Feature/ConversationApiTest.php\ntests/Feature/ExampleTest.php\nphpunit.xml",
        'Completed'
    ],
    [
        20,
        '30-11-2026',
        'Heal International',
        'Work Reporting (Nov)',
        'November 2026 Work Report Excel & CSV Export Automation',
        'Reporting / PM',
        'November month ke deliverables aur consolidated multi-project work reports ko .xlsx aur .csv format me generate karne ke scripts aur web download routes (/download-work-report, /download-heal-report) create kiye.',
        'Built generate_november_report.php and generate_heal_report.php; verified workbooks with PhpSpreadsheet and registered download routes in routes/web.php.',
        "generate_november_report.php\ngenerate_heal_report.php\nroutes/web.php\npublic/reports/November_2026_Complete_Work_Report.xlsx\npublic/reports/Heal_International_Work_Report_November_2026.xlsx",
        'Completed'
    ],
    [
        21,
        '15-12-2026',
        'Heal International',
        'Project Audit & Reporting',
        'Complete Project Work Report (Inception 26/05/2026 to 15/12/2026)',
        'Reporting / Audit',
        'Project ke starting (26/05/2026) se lekar abhi tak (15/12/2026) ke sabhi 33 migrations, 24 models, 20 controllers, 3 services, 3 Artisan commands, 75+ Blade views aur API suites ka complete audit aur executive Excel report tayyar kiya gaya.',
        'Built PhpSpreadsheet-powered generate_complete_project_report.php generating multi-sheet XLSX (Project Tasks + Module Summary) with AutoFilter, frozen headers, multi-line file references and /download-complete-report route.',
        "generate_complete_project_report.php\nroutes/web.php\npublic/reports/Heal_International_Complete_Work_Report.xlsx\npublic/reports/Heal_International_Complete_Work_Report.csv",
        'Completed'
    ],
];

$spreadsheet = new Spreadsheet();
$spreadsheet->getProperties()
    ->setCreator('Heal International Engineering')
    ->setTitle('Work Report | Project: HEAL INTERNATIONAL (26/05/2026 - 15/12/2026)')
    ->setSubject('Complete Project Work Report');

// Shared Styles
$bannerStyle = [
    'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => 'FFFFFFFF'], 'name' => 'Calibri'],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF0F172A']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
];

$headerStyle = [
    'font' => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FFFFFFFF'], 'name' => 'Calibri'],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E293B']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
];

$statusStyle = [
    'font' => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FF15803D'], 'name' => 'Calibri'],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFDCFCE7']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
];

// =========================================================================
// SHEET 1: Project Tasks
// =========================================================================
$sheet1 = $spreadsheet->getActiveSheet();
$sheet1->setTitle('Project Tasks');

$sheet1->setCellValue('A1', 'Work Report | Project: HEAL INTERNATIONAL — Environmental Compliance ERP & Portal | Dates: 26/05/2026 - 15/12/2026');
$sheet1->mergeCells('A1:J1');
$sheet1->getStyle('A1:J1')->applyFromArray($bannerStyle);
$sheet1->getRowDimension(1)->setRowHeight(32);

$headers = [
    'A2' => 'S.No.',
    'B2' => 'Date',
    'C2' => 'Project',
    'D2' => 'Module',
    'E2' => 'Feature / Task',
    'F2' => 'Category',
    'G2' => 'Work Description / Details',
    'H2' => 'Key Changes & Technical Implementation',
    'I2' => 'Files Modified / Created',
    'J2' => 'Status',
];
foreach ($headers as $cell => $text) {
    $sheet1->setCellValue($cell, $text);
}
$sheet1->getStyle('A2:J2')->applyFromArray($headerStyle);
$sheet1->getRowDimension(2)->setRowHeight(26);

$widths1 = ['A' => 7, 'B' => 13, 'C' => 18, 'D' => 25, 'E' => 34, 'F' => 20, 'G' => 54, 'H' => 54, 'I' => 48, 'J' => 14];
foreach ($widths1 as $col => $w) {
    $sheet1->getColumnDimension($col)->setWidth($w);
}

$rowNum = 3;
foreach ($tasks as $row) {
    $isAlt = ($rowNum % 2 === 0);
    $bgColor = $isAlt ? 'FFF8FAFC' : 'FFFFFFFF';

    $sheet1->setCellValue("A{$rowNum}", $row[0]);
    $sheet1->setCellValue("B{$rowNum}", $row[1]);
    $sheet1->setCellValue("C{$rowNum}", $row[2]);
    $sheet1->setCellValue("D{$rowNum}", $row[3]);
    $sheet1->setCellValue("E{$rowNum}", $row[4]);
    $sheet1->setCellValue("F{$rowNum}", $row[5]);
    $sheet1->setCellValue("G{$rowNum}", $row[6]);
    $sheet1->setCellValue("H{$rowNum}", $row[7]);
    $sheet1->setCellValue("I{$rowNum}", $row[8]);
    $sheet1->setCellValue("J{$rowNum}", $row[9]);

    $sheet1->getStyle("A{$rowNum}:I{$rowNum}")->applyFromArray([
        'font' => ['size' => 10, 'color' => ['argb' => 'FF0F172A'], 'name' => 'Calibri'],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
        'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
    ]);

    $sheet1->getStyle("A{$rowNum}:C{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet1->getStyle("A{$rowNum}")->getFont()->setBold(true);
    $sheet1->getStyle("F{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet1->getStyle("J{$rowNum}")->applyFromArray($statusStyle);

    // Dynamic height calculation for wrapped lines + multi-line files
    $linesG = (int) ceil(strlen($row[6]) / 48) + substr_count($row[6], "\n");
    $linesH = (int) ceil(strlen($row[7]) / 48) + substr_count($row[7], "\n");
    $linesI = 0;
    foreach (explode("\n", $row[8]) as $fLine) {
        $linesI += max(1, (int) ceil(strlen($fLine) / 42));
    }
    $maxLines = max($linesG, $linesH, $linesI, 3);
    $sheet1->getRowDimension($rowNum)->setRowHeight(max(55, ($maxLines * 14.5) + 14));

    $rowNum++;
}

$lastRow1 = $rowNum - 1;
$sheet1->setAutoFilter("A2:J{$lastRow1}");
$sheet1->freezePane('A3');

// =========================================================================
// SHEET 2: Module Summary
// =========================================================================
$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle('Module Summary');

$sheet2->setCellValue('A1', 'Module Summary | Project: HEAL INTERNATIONAL — Environmental Compliance ERP & Portal | Dates: 26/05/2026 - 15/12/2026');
$sheet2->mergeCells('A1:F1');
$sheet2->getStyle('A1:F1')->applyFromArray($bannerStyle);
$sheet2->getRowDimension(1)->setRowHeight(32);

$headers2 = [
    'A2' => 'S.No.',
    'B2' => 'Module',
    'C2' => 'Tasks Count',
    'D2' => 'Active Dates',
    'E2' => 'Key Deliverables Covered',
    'F2' => 'Status',
];
foreach ($headers2 as $cell => $text) {
    $sheet2->setCellValue($cell, $text);
}
$sheet2->getStyle('A2:F2')->applyFromArray($headerStyle);
$sheet2->getRowDimension(2)->setRowHeight(26);

$widths2 = ['A' => 8, 'B' => 30, 'C' => 15, 'D' => 24, 'E' => 60, 'F' => 16];
foreach ($widths2 as $col => $w) {
    $sheet2->getColumnDimension($col)->setWidth($w);
}

$modules = [];
foreach ($tasks as $t) {
    $mod = $t[3];
    if (!isset($modules[$mod])) {
        $modules[$mod] = [
            'count' => 0,
            'first_date' => $t[1],
            'last_date' => $t[1],
            'features' => [],
        ];
    }
    $modules[$mod]['count']++;
    $modules[$mod]['last_date'] = $t[1];
    $modules[$mod]['features'][] = $t[4];
}

$rowNum2 = 3;
$idx = 1;
$total = 0;
foreach ($modules as $mod => $info) {
    $total += $info['count'];
    $isAlt = ($rowNum2 % 2 === 0);
    $bgColor = $isAlt ? 'FFF8FAFC' : 'FFFFFFFF';
    $dateSpan = ($info['first_date'] === $info['last_date'])
        ? $info['first_date']
        : $info['first_date'] . ' - ' . $info['last_date'];
    $featText = implode('; ', $info['features']);

    $sheet2->setCellValue("A{$rowNum2}", $idx++);
    $sheet2->setCellValue("B{$rowNum2}", $mod);
    $sheet2->setCellValue("C{$rowNum2}", $info['count']);
    $sheet2->setCellValue("D{$rowNum2}", $dateSpan);
    $sheet2->setCellValue("E{$rowNum2}", $featText);
    $sheet2->setCellValue("F{$rowNum2}", 'Completed');

    $sheet2->getStyle("A{$rowNum2}:E{$rowNum2}")->applyFromArray([
        'font' => ['size' => 10, 'color' => ['argb' => 'FF0F172A'], 'name' => 'Calibri'],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bgColor]],
        'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
    ]);
    $sheet2->getStyle("A{$rowNum2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet2->getStyle("A{$rowNum2}")->getFont()->setBold(true);
    $sheet2->getStyle("C{$rowNum2}:D{$rowNum2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet2->getStyle("F{$rowNum2}")->applyFromArray($statusStyle);

    $linesE = (int) ceil(strlen($featText) / 54);
    $sheet2->getRowDimension($rowNum2)->setRowHeight(max(30, ($linesE * 15) + 12));
    $rowNum2++;
}

$lastDataRow2 = $rowNum2 - 1;
$sheet2->setCellValue("A{$rowNum2}", 'TOTAL');
$sheet2->setCellValue("B{$rowNum2}", 'All ' . count($modules) . ' Project Modules');
$sheet2->setCellValue("C{$rowNum2}", $total);
$sheet2->setCellValue("D{$rowNum2}", '26/05/2026 - 15/12/2026');
$sheet2->setCellValue("E{$rowNum2}", '33 Migrations, 24 Models, 20 Controllers, 3 Services, 3 Commands, 75+ Views');
$sheet2->setCellValue("F{$rowNum2}", '100% Completed');
$sheet2->getStyle("A{$rowNum2}:F{$rowNum2}")->applyFromArray($headerStyle);
$sheet2->getRowDimension($rowNum2)->setRowHeight(30);

$sheet2->setAutoFilter("A2:F{$lastDataRow2}");
$sheet2->freezePane('A3');

// Active sheet back to Sheet 1
$spreadsheet->setActiveSheetIndex(0);

$xlsxPath = $reportsDir . '/Heal_International_Complete_Work_Report.xlsx';
$writer = new Xlsx($spreadsheet);
$writer->save($xlsxPath);
echo "SUCCESS: PhpSpreadsheet XLSX saved at $xlsxPath (" . filesize($xlsxPath) . " bytes)\n";

// Also regenerate CSV
$csvPath = $reportsDir . '/Heal_International_Complete_Work_Report.csv';
$fp = fopen($csvPath, 'w');
fwrite($fp, "\xEF\xBB\xBF");
fputcsv($fp, ['S.No.', 'Date', 'Project', 'Module', 'Feature / Task', 'Category', 'Work Description / Details', 'Key Changes & Technical Implementation', 'Files Modified / Created', 'Status'], ',', '"', '\\');
foreach ($tasks as $row) {
    fputcsv($fp, $row, ',', '"', '\\');
}
fclose($fp);
echo "SUCCESS: CSV saved at $csvPath (" . filesize($csvPath) . " bytes)\n";

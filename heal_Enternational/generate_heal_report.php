<?php

/**
 * Heal International - Dedicated November 2026 Work Report Generator
 * Generates an executive OpenXML Spreadsheet (.xlsx) and CSV
 * formatted exactly according to the user's reference screenshot styling.
 */

$reportsDir = __DIR__ . '/public/reports';
if (!is_dir($reportsDir)) {
    mkdir($reportsDir, 0777, true);
}

$tasks = [
    [
        '1',
        '02-11-2026',
        'Heal International',
        'Authentication & RBAC',
        'Multi-Role Authentication & Permission Guard Matrix',
        'Security / Auth',
        'Web admin aur staff ke liye role-based authentication aur granular permission middleware enforce kiya. Super Admin (Role 1), Client Admin (Role 2), Consultant (Role 3), aur Client (Role 4) ke permissions validate kiye.',
        'CheckPermission middleware, PermissionHelper::hasPermission() logic, roles & permissions tables synchronization.',
        'app/Http/Middleware/CheckPermission.php, app/Helpers/PermissionHelper.php, app/Models/Permission.php',
        'Completed'
    ],
    [
        '2',
        '03-11-2026',
        'Heal International',
        'Client & Company Master',
        'Client Onboarding & Multi-Company Association Architecture',
        'CRM / Master Data',
        'Clients ke under multiple legal industrial companies ko map karne ka module build kiya jisme CIN, GSTIN, district, state, aur industry category (Red, Orange, Green) configure kiye.',
        'ClientController, Company model relations, unique CIN/GSTIN validation rules, client-to-company foreign cascading.',
        'app/Http/Controllers/Admin/ClientController.php, app/Models/Company.php, resources/views/admin/clients/*',
        'Completed'
    ],
    [
        '3',
        '05-11-2026',
        'Heal International',
        'Project Lifecycle Engine',
        'CTE, CTO & EC Project Creation with Environmental Classification',
        'Core / Projects',
        'Consent to Establish (CTE), Consent to Operate (CTO) aur Environmental Clearance (EC) projects ka initial onboarding workflow create kiya with expected completion dates aur Parivesh tracking references.',
        'ProjectController@store, Project model validation, EC project classification tagging, initial stage-1 provisioning.',
        'app/Http/Controllers/Admin/ProjectController.php, app/Models/Project.php, resources/views/admin/projects/create.blade.php',
        'Completed'
    ],
    [
        '4',
        '06-11-2026',
        'Heal International',
        'Staff Assignment & Rostering',
        'Multi-Staff Consultant Team Assignment & Roster Allocation',
        'Project Management',
        'Har project ke liye multiple consultants aur field staff ko JSON array architecture ke through assign aur reassign karne ka mechanism banaya with email alerts.',
        'ProjectController@reassignStaff, assigned_staff_ids JSON casting, User::assignedProjects() spatial relation.',
        'app/Http/Controllers/Admin/ProjectController.php, app/Models/User.php, resources/views/admin/projects/partials/assigned_staff.blade.php',
        'Completed'
    ],
    [
        '5',
        '08-11-2026',
        'Heal International',
        'Compliance Workflow',
        '9-Stage Environmental Clearance Progression & Validation Engine',
        'Workflow / Compliance',
        'Project ke 9 stages (Application Prep, Document Collection, Online Filing, Authority Scrutiny, EDS/Queries, Presentation, Recommendation, Formal Grant, Compliance Monitoring) ke liye progression rules build kiye.',
        'ProjectController@canChangeStage, Stage model, saveStageUpdate method, stage audit logs creation.',
        'app/Http/Controllers/Admin/ProjectController.php, app/Models/Stage.php, resources/views/admin/projects/partials/workflow.blade.php',
        'Completed'
    ],
    [
        '6',
        '10-11-2026',
        'Heal International',
        'Project Lock System',
        'Regulatory Submission State Locking & Edit Protection',
        'Compliance / Security',
        'Jab project official government portal scrutiny me enter hota hai tab accidental client document tampering ya changes ko block karne ke liye dynamic project lock mechanism implement kiya.',
        'ProjectLockHelper::isLocked(), ProjectLockHelper::message(), client API request guards.',
        'app/Helpers/ProjectLockHelper.php, app/Http/Controllers/Api/DocumentApiController.php',
        'Completed'
    ],
    [
        '7',
        '11-11-2026',
        'Heal International',
        'Document Management',
        'Compliance Documents Verification, Approval & Rejection Stepper',
        'Documents / Review',
        'DPR, KML/KMZ site boundaries, toposheet, water balance, fire NOC aur land ownership documents ke liye multi-state verification (Pending, Verified, Rejected with remarks) workflow develop kiya.',
        'DocumentController@verifyDocument, DocumentController@rejectDocument, Document model status transitions.',
        'app/Http/Controllers/Admin/DocumentController.php, app/Models/Document.php, resources/views/admin/projects/partials/documents.blade.php',
        'Completed'
    ],
    [
        '8',
        '12-11-2026',
        'Heal International',
        'Document Automation',
        'Client Document Submission Automated Reminder Engine',
        'Console / Automation',
        'Pending mandatory compliance documents ke liye automated daily reminder notification console command create kiya jo client aur assigned consultant ko alerts bhejta hai.',
        'ProjectDocumentReminder command, schedule in console/Kernel, client notification queue dispatch.',
        'app/Console/Commands/ProjectDocumentReminder.php, app/Console/Kernel.php',
        'Completed'
    ],
    [
        '9',
        '14-11-2026',
        'Heal International',
        'Authority Queries Workflow',
        'Government Authority Query Tracking & Evidence Review Hub',
        'Compliance / Queries',
        'MPPCB / MoEFCC authority dwara raise ki gayi queries (EDS/ADS) ko track karne, internal consultant review remarks likhne, aur client response attachments upload karne ka 4-step workflow banaya.',
        'ProjectController (storeQuery, saveQueryStaffRemarks, submitQueryResponse, viewQuery), ProjectQuery model.',
        'app/Http/Controllers/Admin/ProjectController.php, app/Models/ProjectQuery.php, resources/views/admin/projects/partials/queries.blade.php',
        'Completed'
    ],
    [
        '10',
        '16-11-2026',
        'Heal International',
        'Regulatory Forms Engine',
        'Statutory Environmental Application Form Capture & Editing',
        'Forms / Regulatory',
        'Pollution control boards ke statutory Form 1, Form 1A, aur CTE application forms ke liye interactive web forms develop kiye jisme technical plant capacity aur discharge details capture hoti hain.',
        'ProjectController (generateForm, viewForm, editForm, updateForm), FormData model, dynamic JSON payload schema.',
        'app/Http/Controllers/Admin/ProjectController.php, app/Models/FormData.php, resources/views/admin/projects/forms/*',
        'Completed'
    ],
    [
        '11',
        '17-11-2026',
        'Heal International',
        'PDF Generation Engine',
        'Official Environmental Application PDF Generation & Print Layout',
        'Export / PDF',
        'Form data aur client declaration ko official government submission format me render karne ke liye DomPDF engine integrate kiya with printable CSS layout.',
        'ProjectController@generateFormPdf, Barryvdh\DomPDF stream, custom legal print media stylesheet.',
        'app/Http/Controllers/Admin/ProjectController.php, resources/views/admin/projects/forms/print.blade.php',
        'Completed'
    ],
    [
        '12',
        '18-11-2026',
        'Heal International',
        'Credentials Vault',
        'Government Compliance Portal Credentials Secure Vault',
        'Security / Vault',
        'Parivesh, MPPCB XGN aur MoEFCC portals ke client login IDs aur encrypted passwords ko manage karne ke liye secure credentials manager create kiya with access logs.',
        'PortalCredentialController, PortalCredential model, encrypted password storage via Laravel Crypt.',
        'app/Http/Controllers/Admin/PortalCredentialController.php, app/Models/PortalCredential.php, resources/views/admin/projects/partials/credentials.blade.php',
        'Completed'
    ],
    [
        '13',
        '19-11-2026',
        'Heal International',
        'Portal Sync Microservice',
        'Automated Parivesh & MPPCB Portal Status Synchronization Microservice',
        'Integrations / Sync',
        'Government portals se application IDs ke status aur remarks ko auto-fetch karke local database me sync karne wala microservice controller aur console command build kiya.',
        'PortalSyncApiController, PortalStatusSync command, portal_status_sync_logs audit tracking.',
        'app/Http/Controllers/Api/PortalSyncApiController.php, app/Console/Commands/PortalStatusSync.php, app/Models/PortalStatusSyncLog.php',
        'Completed'
    ],
    [
        '14',
        '20-11-2026',
        'Heal International',
        'API Security & Tokens',
        'Portal Sync Webhook Security Token Middleware',
        'Security / Middleware',
        'External scraping scripts aur sync microservices ke unauthorized execution ko prevent karne ke liye secret bearer token verification middleware implement kiya.',
        'VerifyPortalSyncToken middleware registered in bootstrap/app.php, applied on internal/portal-sync route group.',
        'app/Http/Middleware/VerifyPortalSyncToken.php, bootstrap/app.php, routes/api.php',
        'Completed'
    ],
    [
        '15',
        '21-11-2026',
        'Heal International',
        'Client REST API (v1)',
        'Client Self-Service Mobile & Web REST API Suite',
        'API / Client Me',
        'Client portal ke liye JWT-protected self APIs develop kiye: Profile view/update (/v1/clients/me), password change, active project telemetry, current stage progress, notifications, aur download forms.',
        'ClientApiController (me, updateMe, changePassword, myQueries, activity, myForms), ProjectApiController (myProject, status).',
        'app/Http/Controllers/Api/ClientApiController.php, app/Http/Controllers/Api/ProjectApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '16',
        '23-11-2026',
        'Heal International',
        'Mobile Client Documents API',
        'Client Document Upload & Re-Upload Mobile Endpoints',
        'API / Documents',
        'Mobile application se compliance documents directly upload aur re-upload karne ke endpoints create kiye with 25MB file validation (PDF, JPG, PNG) aur staff review status return.',
        'DocumentApiController (myDocuments, upload, reupload), file storage linking to public disk.',
        'app/Http/Controllers/Api/DocumentApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '17',
        '24-11-2026',
        'Heal International',
        'Staff Mobile Document Actions',
        'Staff Field Verification & On-Behalf Upload REST APIs',
        'API / Staff Actions',
        'Field consultants ke liye clients ke documents ko verify/reject karne aur client ke behalf par documents upload karne ke mobile endpoints provide kiye.',
        'DocumentApiController (getClientDocuments, verifyDocument, rejectDocument, uploadOnBehalf).',
        'app/Http/Controllers/Api/DocumentApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '18',
        '25-11-2026',
        'Heal International',
        'Project Governance',
        'Project Closure & Audit Reopening Workflow',
        'Governance / Audit',
        'Clearance certificate issue hone par project formal closure workflow, aur authority appeal ke liye mandatory reason aur audit logging ke sath project reopen feature banaya.',
        'ProjectController@reopenProject, AuditLog recording, reopen_reason and reopened_stage_id tracking.',
        'app/Http/Controllers/Admin/ProjectController.php, app/Models/AuditLog.php',
        'Completed'
    ],
    [
        '19',
        '26-11-2026',
        'Heal International',
        'Task & Milestone Tracking',
        'Internal Staff Task Assignment & Deadlines Management',
        'Project Management',
        'Project ke internal compliance milestones, field inspections, sampling schedules aur water testing tasks ke liye task manager CRUD aur deadline tracking develop kiya.',
        'TaskController (index, create, store, edit, update, destroy), Task model relationships.',
        'app/Http/Controllers/Admin/TaskController.php, app/Models/Task.php, resources/views/admin/tasks/*',
        'Completed'
    ],
    [
        '20',
        '27-11-2026',
        'Heal International',
        'Audit Trail & Observability',
        'Enterprise Activity Stream & Forensic Audit Logging Hub',
        'Security / Compliance',
        'System me hone wale har action (login, stage change, file upload, message send, query response) ko IP address, user agent, old/new values ke sath audit trail me record kiya.',
        'AuditLogController, AuditLog model automated event capture hooks.',
        'app/Http/Controllers/Admin/AuditLogController.php, app/Models/AuditLog.php, resources/views/admin/projects/partials/audit.blade.php',
        'Completed'
    ],
    [
        '21',
        '28-11-2026',
        'Heal International',
        'Client Communications',
        'Project-Centric Client & Consultant Messaging Interface',
        'Messaging / UI',
        'Client aur consultants ke beech project-specific chat interface banaya jisme document attachments, system notification badges, date dividers aur checkmark delivery status show hote hain.',
        'MessageController@store, messages.blade.php partial, file attachment storage in admin/uploads/messages.',
        'app/Http/Controllers/Admin/MessageController.php, resources/views/admin/projects/partials/messages.blade.php',
        'Completed'
    ],
    [
        '22',
        '30-11-2026',
        'Heal International',
        'Core Infrastructure & DevOps',
        'Local Environment Recovery & 500 Server Error Debugging',
        'DevOps / Bugfix',
        'Live production database credential mismatch (u532655452_heal_national) ko diagnose kiya. Local Laragon MySQL (heal_enternational_db) credentials bind kiye, configuration caches purge kiye aur application error-free restore ki.',
        'Updated .env (APP_ENV=local, APP_DEBUG=true, DB_HOST=127.0.0.1, DB_DATABASE=heal_enternational_db), ran php artisan config:clear, route:clear, view:clear. Verified 200 OK runtime.',
        '.env, bootstrap/cache, storage/logs/laravel.log',
        'Completed'
    ],
    [
        '23',
        '30-11-2026',
        'Heal International',
        'Conversation Read Receipts',
        'Read Receipts Database Architecture & Schema Migrations',
        'Database / Schema',
        'Conversations aur individual message read status tracking ke liye 4 dedicated migrations create aur execute ki: conversations table, messages.conversation_id foreign key, message_read_receipts, aur conversation_participants.',
        'Schema::create migrations with cascading foreign keys, indexes on user_id and read_at, unique constraint on (message_id, user_id).',
        'database/migrations/2026_11_30_000001..000004_*.php',
        'Completed'
    ],
    [
        '24',
        '30-11-2026',
        'Heal International',
        'Conversation Models',
        'Eloquent Relationships & Dynamic Project ID Fallback Resolver',
        'Backend / Models',
        'Conversation, MessageReadReceipt, ConversationParticipant models create kiye. Conversation::resolve() method banaya jo conversation ID aur project ID dono ko seamlessly handle karta hai bina kisi breaking change ke.',
        'Conversation.php, MessageReadReceipt.php, ConversationParticipant.php, updated Message.php, Project.php, User.php relations.',
        'app/Models/Conversation.php, app/Models/MessageReadReceipt.php, app/Models/ConversationParticipant.php, app/Models/Message.php',
        'Completed'
    ],
    [
        '25',
        '30-11-2026',
        'Heal International',
        'Read Receipt REST APIs',
        'Single Message Read Tracking API (PATCH /api/messages/:id/read)',
        'Backend / API',
        'Logged-in user dwara specific message ko read mark karne ka endpoint implement kiya. Receipt store karta hai, participant last read record karta hai, aur client/staff legacy columns ko backward compatible update karta hai.',
        'ConversationApiController@markMessageRead, JWT auth verification, transaction safety, structured JSON response.',
        'app/Http/Controllers/Api/ConversationApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '26',
        '30-11-2026',
        'Heal International',
        'Bulk Conversation Read API',
        'Mark All Unread Messages in Conversation API (PATCH /api/conversations/:id/read)',
        'Backend / API',
        'Conversation ke sabhi unread messages ko single request me read mark karne ka bulk action endpoint build kiya jisme marked count aur read timestamp return hota hai.',
        'ConversationApiController@markConversationRead, bulk insert into message_read_receipts, conversation_participants last_read sync.',
        'app/Http/Controllers/Api/ConversationApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '27',
        '30-11-2026',
        'Heal International',
        'Message Telemetry API',
        'Fetch Messages with Dynamic Sent/Seen & Read Receipts Details API',
        'Backend / API',
        'GET /api/conversations/:conversationId/messages endpoint develop kiya jo sender ke liye dynamically "sent" vs "seen" status, is_seen flag, seen_count, first_seen_at aur full recipient read receipts return karta hai.',
        'ConversationApiController@getMessages, eager loaded sender and readReceipts relations, full asset URL generation for attachments.',
        'app/Http/Controllers/Api/ConversationApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '28',
        '30-11-2026',
        'Heal International',
        'Read Receipts Summary API',
        'Conversation-Wide Read Receipts & Participant Unread Counters API',
        'Backend / API',
        'GET /api/conversations/:conversationId/read-receipts endpoint banaya jo har participant (Client, Super Admin, Consultant) ka last seen message ID, last seen timestamp, pending unread messages count aur message-level audit return karta hai.',
        'ConversationApiController@getReadReceipts, participant aggregation, unread delta calculation, message preview truncation.',
        'app/Http/Controllers/Api/ConversationApiController.php, routes/api.php',
        'Completed'
    ],
    [
        '29',
        '30-11-2026',
        'Heal International',
        'Routing & Backward Compatibility',
        'Standard & v1 Alias Routes Registration',
        'Routing / API',
        'User dwara required charo endpoints ko routes/api.php me mount kiya under JWT auth guard. Sath hi v1 prefix alias (/api/v1/conversations/...) bhi add kiya taaki mobile aur web clients smoothly communicate kar sakein.',
        'Route::middleware("auth:api")->group, standard and v1 alias route declarations, route cache flushed.',
        'routes/api.php',
        'Completed'
    ],
    [
        '30',
        '30-11-2026',
        'Heal International',
        'Quality Assurance & Testing',
        'Full Automated Pest/PHPUnit Test Suite & Live MySQL DB Verification',
        'QA / Testing',
        'Conversation APIs ke liye 10 automated test cases (31 assertions) likhe aur pass karwaye. Sath hi local MySQL heal_enternational_db ke real project data par live JWT integration testing perform karke 100% green verify kiya.',
        'ConversationApiTest.php test suite, PHPUnit 11 execution, JWT authentication simulation, MySQL live assertions.',
        'tests/Feature/ConversationApiTest.php, tests/Feature/ExampleTest.php',
        'Completed'
    ]
];

echo "Total Heal International Tasks: " . count($tasks) . "\n";

// Function to generate the Styled Sheet XML
function generateWorksheetXml($bannerTitle, $rows) {
    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <cols>
        <col min="1" max="1" width="8" customWidth="1"/>
        <col min="2" max="2" width="13" customWidth="1"/>
        <col min="3" max="3" width="18" customWidth="1"/>
        <col min="4" max="4" width="26" customWidth="1"/>
        <col min="5" max="5" width="34" customWidth="1"/>
        <col min="6" max="6" width="22" customWidth="1"/>
        <col min="7" max="7" width="58" customWidth="1"/>
        <col min="8" max="8" width="58" customWidth="1"/>
        <col min="9" max="9" width="42" customWidth="1"/>
        <col min="10" max="10" width="14" customWidth="1"/>
    </cols>
    <sheetData>';

    // Row 1: Header Banner (Merged A1:J1)
    $xml .= '<row r="1" ht="34" customHeight="1">
        <c r="A1" s="2" t="inlineStr"><is><t>' . htmlspecialchars($bannerTitle) . '</t></is></c>
        <c r="B1" s="2"/><c r="C1" s="2"/><c r="D1" s="2"/><c r="E1" s="2"/><c r="F1" s="2"/><c r="G1" s="2"/><c r="H1" s="2"/><c r="I1" s="2"/><c r="J1" s="2"/>
    </row>';

    // Row 2: Column Headers
    $xml .= '<row r="2" ht="26" customHeight="1">
        <c r="A2" s="1" t="inlineStr"><is><t>S.No.</t></is></c>
        <c r="B2" s="1" t="inlineStr"><is><t>Date</t></is></c>
        <c r="C2" s="1" t="inlineStr"><is><t>Project</t></is></c>
        <c r="D2" s="1" t="inlineStr"><is><t>Module</t></is></c>
        <c r="E2" s="1" t="inlineStr"><is><t>Feature / Task</t></is></c>
        <c r="F2" s="1" t="inlineStr"><is><t>Category</t></is></c>
        <c r="G2" s="1" t="inlineStr"><is><t>Work Description / Details</t></is></c>
        <c r="H2" s="1" t="inlineStr"><is><t>Key Changes &amp; Technical Implementation</t></is></c>
        <c r="I2" s="1" t="inlineStr"><is><t>Files Modified / Created</t></is></c>
        <c r="J2" s="1" t="inlineStr"><is><t>Status</t></is></c>
    </row>';

    $rowNum = 3;
    foreach ($rows as $row) {
        $cellStyle = ($rowNum % 2 === 1) ? '0' : '5';
        $xml .= '<row r="' . $rowNum . '" ht="65" customHeight="1">';
        $xml .= '<c r="A' . $rowNum . '" s="4" t="n"><v>' . (int)$row[0] . '</v></c>';
        $xml .= '<c r="B' . $rowNum . '" s="4" t="inlineStr"><is><t>' . htmlspecialchars($row[1]) . '</t></is></c>';
        $xml .= '<c r="C' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[2]) . '</t></is></c>';
        $xml .= '<c r="D' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[3]) . '</t></is></c>';
        $xml .= '<c r="E' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[4]) . '</t></is></c>';
        $xml .= '<c r="F' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[5]) . '</t></is></c>';
        $xml .= '<c r="G' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[6]) . '</t></is></c>';
        $xml .= '<c r="H' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[7]) . '</t></is></c>';
        $xml .= '<c r="I' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($row[8]) . '</t></is></c>';
        $xml .= '<c r="J' . $rowNum . '" s="3" t="inlineStr"><is><t>' . htmlspecialchars($row[9]) . '</t></is></c>';
        $xml .= '</row>';
        $rowNum++;
    }

    $xml .= '</sheetData>
    <mergeCells count="1"><mergeCell ref="A1:J1"/></mergeCells>
</worksheet>';
    return $xml;
}

// Function to generate Module Summary Sheet
function generateHealSummaryXml($tasks) {
    $moduleCounts = [];
    foreach ($tasks as $t) {
        $mod = $t[3];
        if (!isset($moduleCounts[$mod])) {
            $moduleCounts[$mod] = 0;
        }
        $moduleCounts[$mod]++;
    }

    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <cols>
        <col min="1" max="1" width="8" customWidth="1"/>
        <col min="2" max="2" width="35" customWidth="1"/>
        <col min="3" max="3" width="22" customWidth="1"/>
        <col min="4" max="4" width="20" customWidth="1"/>
        <col min="5" max="5" width="20" customWidth="1"/>
    </cols>
    <sheetData>
        <row r="1" ht="34" customHeight="1">
            <c r="A1" s="2" t="inlineStr"><is><t>Heal International | Module-Wise Deliverables Summary | November 2026</t></is></c>
            <c r="B1" s="2"/><c r="C1" s="2"/><c r="D1" s="2"/><c r="E1" s="2"/>
        </row>
        <row r="2" ht="26" customHeight="1">
            <c r="A2" s="1" t="inlineStr"><is><t>#</t></is></c>
            <c r="B2" s="1" t="inlineStr"><is><t>Core Functional Module</t></is></c>
            <c r="C2" s="1" t="inlineStr"><is><t>Deliverables Count</t></is></c>
            <c r="D2" s="1" t="inlineStr"><is><t>Active Period</t></is></c>
            <c r="E2" s="1" t="inlineStr"><is><t>Audit Status</t></is></c>
        </row>';

    $rowNum = 3;
    $i = 1;
    $total = 0;
    foreach ($moduleCounts as $mod => $cnt) {
        $total += $cnt;
        $cellStyle = ($rowNum % 2 === 1) ? '0' : '5';
        $xml .= '<row r="' . $rowNum . '" ht="28" customHeight="1">';
        $xml .= '<c r="A' . $rowNum . '" s="4" t="n"><v>' . $i++ . '</v></c>';
        $xml .= '<c r="B' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($mod) . '</t></is></c>';
        $xml .= '<c r="C' . $rowNum . '" s="4" t="n"><v>' . $cnt . '</v></c>';
        $xml .= '<c r="D' . $rowNum . '" s="4" t="inlineStr"><is><t>November 2026</t></is></c>';
        $xml .= '<c r="E' . $rowNum . '" s="3" t="inlineStr"><is><t>100% Completed</t></is></c>';
        $xml .= '</row>';
        $rowNum++;
    }

    // Total Row
    $xml .= '<row r="' . $rowNum . '" ht="30" customHeight="1">';
    $xml .= '<c r="A' . $rowNum . '" s="1" t="inlineStr"><is><t>TOTAL</t></is></c>';
    $xml .= '<c r="B' . $rowNum . '" s="1" t="inlineStr"><is><t>Heal International ERP &amp; Portal</t></is></c>';
    $xml .= '<c r="C' . $rowNum . '" s="1" t="n"><v>' . $total . '</v></c>';
    $xml .= '<c r="D' . $rowNum . '" s="1" t="inlineStr"><is><t>01/11/26 - 30/11/26</t></is></c>';
    $xml .= '<c r="E' . $rowNum . '" s="1" t="inlineStr"><is><t>100% Verified</t></is></c>';
    $xml .= '</row>';

    $xml .= '</sheetData>
    <mergeCells count="1"><mergeCell ref="A1:E1"/></mergeCells>
</worksheet>';
    return $xml;
}

// 2. Package XLSX Workbook
$xlsxPath = $reportsDir . '/Heal_International_Work_Report_November_2026.xlsx';
$zip = new ZipArchive();
if ($zip->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
    // [Content_Types].xml
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>');

    // _rels/.rels
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

    // xl/_rels/workbook.xml.rels
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
    <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

    // xl/workbook.xml
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="Heal International Tasks" sheetId="1" r:id="rId1"/>
        <sheet name="Module Summary" sheetId="2" r:id="rId2"/>
    </sheets>
</workbook>');

    // xl/styles.xml
    $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="5">
        <font><sz val="10"/><color rgb="FF0F172A"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
        <font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10"/><color rgb="FF15803D"/><name val="Segoe UI"/></font>
        <font><b/><sz val="10"/><color rgb="FF0F172A"/><name val="Segoe UI"/></font>
    </fonts>
    <fills count="6">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FF1E293B"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FF0F172A"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>
    </fills>
    <borders count="2">
        <border><left/><right/><top/><bottom/><diagonal/></border>
        <border>
            <left style="thin"><color rgb="FFCBD5E1"/></left>
            <right style="thin"><color rgb="FFCBD5E1"/></right>
            <top style="thin"><color rgb="FFCBD5E1"/></top>
            <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>
        </border>
    </borders>
    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="6">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
        <xf numFmtId="0" fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
        <xf numFmtId="0" fontId="2" fillId="3" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
        <xf numFmtId="0" fontId="3" fillId="4" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>
        <xf numFmtId="0" fontId="4" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>
        <xf numFmtId="0" fontId="0" fillId="5" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
    </cellXfs>
</styleSheet>');

    // Sheet 1: Tasks
    $sheet1Xml = generateWorksheetXml(
        'Work Report | Project: Heal International | Environmental Compliance ERP & Portal | Dates: 01/11/26 - 30/11/26',
        $tasks
    );
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);

    // Sheet 2: Summary
    $sheet2Xml = generateHealSummaryXml($tasks);
    $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);

    $zip->close();
    echo "SUCCESS: Heal International XLSX generated at: $xlsxPath\n";
} else {
    echo "FAILED to create XLSX zip package\n";
}

// 3. Save CSV version
$csvPath = $reportsDir . '/Heal_International_Work_Report_November_2026.csv';
$fp = fopen($csvPath, 'w');
fputcsv($fp, ['S.No.', 'Date', 'Project', 'Module', 'Feature / Task', 'Category', 'Work Description / Details', 'Key Changes & Technical Implementation', 'Files Modified / Created', 'Status'], ',', '"', '\\');
foreach ($tasks as $row) {
    fputcsv($fp, $row, ',', '"', '\\');
}
fclose($fp);
echo "SUCCESS: Heal International CSV generated at: $csvPath\n";

<?php

/**
 * November 2026 Full Month Work Report Generator
 * Generates an executive-styled multi-sheet OpenXML XLSX spreadsheet (.xlsx),
 * CSV export, and HTML view formatted exactly to the screenshot's specifications.
 */

$reportsDir = __DIR__ . '/public/reports';
if (!is_dir($reportsDir)) {
    mkdir($reportsDir, 0777, true);
}

// 1. Compile Data for 17-30 Nov (Sprint 2)
$sprint2CsvPath = 'C:/laragon/www/rapido-dashboard/public/reports/Work_Report_17_to_30_Nov_2026.csv';
$sprint2Rows = [];
if (file_exists($sprint2CsvPath)) {
    $raw = array_map('str_getcsv', file($sprint2CsvPath));
    array_shift($raw); // remove header
    $sprint2Rows = $raw;
}

// Append today's Heal International tasks
$sprint2Rows[] = [
    '103',
    '30-11-2026',
    'Heal International',
    'Core Infrastructure & DB',
    'Local Environment Recovery & 500 Server Error Debugging',
    'DevOps / Bugfix',
    'Live production database credential mismatch resolved. Synchronized local Laragon MySQL (heal_enternational_db) in .env, flushed Laravel configuration, route and view caches, and restored application runtime on http://127.0.0.1:8000.',
    'Updated .env (APP_ENV=local, APP_DEBUG=true, DB_HOST=127.0.0.1, DB_DATABASE=heal_enternational_db), executed php artisan config:clear, route:clear, view:clear. Resolved 500 Server Error.',
    '.env, bootstrap/cache, storage/logs/laravel.log',
    'Completed'
];

$sprint2Rows[] = [
    '104',
    '30-11-2026',
    'Heal International',
    'Client Communications',
    'Conversation & Message Read-Receipts System Architecture',
    'Backend / API',
    'Comprehensive real-time read receipt and conversation tracking architecture implemented across 4 master REST endpoints: PATCH /api/messages/:messageId/read, PATCH /api/conversations/:conversationId/read, GET /api/conversations/:conversationId/messages, and GET /api/conversations/:conversationId/read-receipts.',
    'Created 4 database migrations (conversations, messages.conversation_id, message_read_receipts, conversation_participants), 3 Eloquent models, ConversationApiController, JWT auth integration, and 100% automated test coverage in Pest/PHPUnit (10/10 passed).',
    'ConversationApiController.php, Conversation.php, MessageReadReceipt.php, ConversationParticipant.php, Message.php, routes/api.php, tests/Feature/ConversationApiTest.php',
    'Completed'
];

// 2. Compile Data for Early & Mid November (01-16 Nov)
$fullMonthRows = [];

// Phase 1: 01-09 Nov (Marksmen Heavy Machinery Dashboard & Systems)
$marksmenRows = [
    ['1', '01-11-2026', 'Marksmen', 'Admin Security', 'Admin Authentication & Access Control', 'Security / Auth', 'Dedicated admin authentication entry point (/admin/login) with strict form validation, email and password credentials verification against the users table, and guest redirection logic.', 'Admin\AuthController@login, session fixation protection, CSRF token validation.', 'AuthController.php, login.blade.php, routes/web.php', 'Completed'],
    ['2', '01-11-2026', 'Marksmen', 'Admin Security', 'Role-Based Administrative Guard Middleware', 'Security / Middleware', 'Custom AdminMiddleware filtering all requests under the /admin route group. Inspects auth()->check() and enforces strict role comparison.', 'AdminMiddleware.php registered in bootstrap/app.php, applied on admin route group.', 'AdminMiddleware.php, bootstrap/app.php', 'Completed'],
    ['3', '02-11-2026', 'Marksmen', 'Security & Crypto', 'Bcrypt Password Hashing & Encryption Standard', 'Security / Crypto', 'High-entropy Bcrypt encryption with default 12 hashing rounds applied to all administrator and staff passwords against rainbow table and brute-force attacks.', 'Hash::make(), User model password casting, migrations/0001_01_01_000000_create_users_table.php.', 'User.php, 0001_01_01_000000_create_users_table.php', 'Completed'],
    ['4', '02-11-2026', 'Marksmen', 'Admin Profile', 'Admin Password Management & Change Password Portal', 'Security / Profile', 'Self-service administrative password modification portal (/admin/change-password) requiring verification of existing current_password, confirmation matching, and 8-character minimum complexity rules.', 'Admin\AuthController@showChangePassword, Admin\AuthController@changePassword.', 'AuthController.php, change-password.blade.php', 'Completed'],
    ['5', '02-11-2026', 'Marksmen', 'Session Security', 'Admin Session Invalidation & Secure Logout', 'Security / Session', 'POST-only logout handler (/admin/logout) that flushes all administrative session payloads, executes session ID regeneration, and invalidates CSRF tokens.', 'Admin\AuthController@logout, header partial logout trigger, routes/web.php.', 'AuthController.php, header.blade.php, web.php', 'Completed'],
    ['6', '03-11-2026', 'Marksmen', 'KPI Analytics', 'Aggregate KPI Metrics Counter Engine', 'UI / Analytics', 'Central statistics processing engine executing real-time Eloquent queries across 7 core metrics: Category count, Media Gallery, Product Enquiries, Contact Enquiries, Active Job Openings, Applications, Clients.', 'DashboardController@index, Category::count(), Gallery::count(), ProductEnquiry::count(), Client::count().', 'DashboardController.php, dashboard.blade.php', 'Completed'],
    ['7', '03-11-2026', 'Marksmen', 'Lead Monitoring', 'Recent Heavy Machinery Product Enquiries Feed', 'UI / Feeds', 'Real-time dashboard activity widget displaying the 5 most recent customer equipment inquiries with applicant name, requested machinery portfolio, location, and quick-action view link.', 'ProductEnquiry::latest()->take(5)->get(), dashboard enquiry component.', 'DashboardController.php, dashboard.blade.php', 'Completed'],
    ['8', '03-11-2026', 'Marksmen', 'Communications', 'Recent Website Contact Enquiries Feed', 'UI / Feeds', 'Dashboard communications feed monitoring the 5 latest customer messages submitted via the website contact form, displaying location badges, customer query excerpt, and lead review trigger.', 'ContactEnquiry::latest()->take(5)->get(), dashboard contact component.', 'DashboardController.php, dashboard.blade.php', 'Completed'],
    ['9', '03-11-2026', 'Marksmen', 'Recruitment', 'Recent Candidate Applications & Talent Stream', 'UI / Feeds', 'Real-time talent acquisition stream rendering the 5 latest job applications, eagerly loading jobOpening relationship to display position title, applicant city, and review shortcut.', 'JobApplication::with("jobOpening")->latest()->take(5)->get().', 'DashboardController.php, dashboard.blade.php', 'Completed'],
    ['10', '03-11-2026', 'Marksmen', 'Category Catalog', 'Heavy Machinery Category Management (CRUD)', 'Catalog / CRUD', 'Comprehensive machinery category taxonomy system with name, slug auto-generation, icon upload, and equipment count tracking.', 'CategoryController resource methods, file upload handling, slug uniqueness validation.', 'CategoryController.php, Category.php, categories/*.blade.php', 'Completed'],
    ['11', '04-11-2026', 'Marksmen', 'Product Catalog', 'Industrial Machinery Equipment Management', 'Catalog / Products', 'Full product lifecycle management for earthmoving, mining, and crushing machinery with specifications, PDF brochures, model numbers, and multi-angle image gallery.', 'ProductController, ProductSpecification model, multi-file uploads.', 'ProductController.php, Product.php, products/*.blade.php', 'Completed'],
    ['12', '05-11-2026', 'Marksmen', 'Media Gallery', 'Project Showcase & Equipment Gallery Hub', 'Media / CMS', 'Categorized visual portfolio hub for deployed equipment, factory setups, and client site operations with lazy-loaded image grid and lightbox preview.', 'GalleryController, GalleryCategory model, image thumbnail compression.', 'GalleryController.php, Gallery.php, gallery/*.blade.php', 'Completed'],
    ['13', '06-11-2026', 'Marksmen', 'Corporate Clients', 'Client Showcase & Brand Partnerships', 'Marketing / CMS', 'Enterprise client portfolio management with brand logos, website URLs, industry sector tags, and homepage marquee integration.', 'ClientController resource routes, logo upload validation.', 'ClientController.php, Client.php, clients/*.blade.php', 'Completed'],
    ['14', '07-11-2026', 'Marksmen', 'Career Portal', 'Job Openings & Candidate Application Pipeline', 'HR / Careers', 'Job vacancy publishing portal with department, experience level, location, and candidate application review with downloadable resume PDFs.', 'JobOpeningController, JobApplicationController, resume storage.', 'JobOpeningController.php, JobApplicationController.php, careers/*.blade.php', 'Completed'],
    ['15', '08-11-2026', 'Marksmen', 'Lead Inquiries', 'Product Quote & Machinery Inquiry Management', 'CRM / Leads', 'Structured machinery inquiry review system with customer details, machine model, inquiry date, priority status, and export to Excel.', 'ProductEnquiryController, status update workflow, Excel export stream.', 'ProductEnquiryController.php, ProductEnquiry.php, enquiries/*.blade.php', 'Completed'],
    ['16', '09-11-2026', 'Marksmen', 'Public REST APIs', 'Asynchronous Product Quote & Lead Capture APIs', 'API / Integrations', 'Public endpoints (/product-enquiry, /contact-enquiry) for AJAX website form submissions with payload validation, JSON responses, and instant email triggers.', 'FrontendEnquiryController@store, API rate limiting, mail notification queue.', 'FrontendEnquiryController.php, api.php, web.php', 'Completed'],
];

foreach ($marksmenRows as $r) {
    $fullMonthRows[] = $r;
}

// Phase 2: 10-16 Nov (Rapido Module 1-9 & Somya Group HRMS)
$midNovRapido = [
    ['17', '10-11-2026', 'Rapido', 'Project Bootstrap', 'Laravel 12 Setup & MySQL DB Connection', 'Backend / DB', 'Etiop Rapido ke liye Laravel setup aur phpMyAdmin repaid-dashboard database connect kiya.', '.env bind, bootstrap redirection, Laragon vhost setup.', '.env, bootstrap/app.php, config/database.php', 'Completed'],
    ['18', '10-11-2026', 'Rapido', 'Auth & Security', 'Admin Login, Logout & Session Fixation Protection', 'Auth / Security', 'Email/Password validation, Remember Me, inactive account login block.', 'AuthController@login, session fixation protection enforce ki.', 'AuthController.php, login.blade.php, web.php', 'Completed'],
    ['19', '10-11-2026', 'Rapido', 'Users (Riders)', 'Customers CRUD & Status Toggle System', 'Users / CRUD', 'Passengers add, edit, view, delete aur status (Active/Inactive) toggle system.', 'UserController resource routes, self-delete restriction.', 'UserController.php, User.php, users/*.blade.php', 'Completed'],
    ['20', '10-11-2026', 'Rapido', 'Captains & Fleet', 'Drivers Fleet CRUD & Vehicle Specs', 'Fleet / Management', 'Captains onboard (Bike, Auto, Car, Taxi), plate number, license aur star ratings.', 'DriverController, unique plate/license validation.', 'DriverController.php, Driver.php, drivers/*.blade.php', 'Completed'],
    ['21', '10-11-2026', 'Rapido', 'Compliance', 'Document Upload & Verification Engine', 'Fleet / Documents', 'License aur Vehicle Bolo upload, Verified/Pending/Rejected status toggle.', 'File upload to public disk, storage:link linked.', 'DriverController.php, drivers/show.blade.php', 'Completed'],
    ['22', '10-11-2026', 'Rapido', 'Ride Bookings', 'Trip Lifecycle & ETB Fares Engine', 'Trips / Settlement', 'Addis Ababa routes, distance (KM), fare (ETB), Telebirr/CBE payment.', 'RideController, auto RAP-XXXXX trip code generator.', 'RideController.php, Ride.php, rides/*.blade.php', 'Completed'],
    ['23', '10-11-2026', 'Rapido', 'Operations Dashboard', 'Real-Time KPI Statistics & Analytics', 'UI / Analytics', 'Live counters (Customers, Captains, 80% Fleet, Revenue, Vehicle breakdown).', 'DashboardController@index aggregate queries.', 'DashboardController.php, dashboard.blade.php', 'Completed'],
    ['24', '11-11-2026', 'Rapido', 'Driver REST APIs', 'Driver Mobile 10 Core Lifecycle APIs', 'Mobile / Driver API', 'Driver login, profile, vehicle info, online/offline status, incoming trip requests, accept/reject, arrival, start/end ride, live telemetry coordinates.', 'DriverApiController 10 master methods, Sanctum auth tokens, GPS telemetry store.', 'DriverApiController.php, routes/api.php, Driver.php', 'Completed'],
    ['25', '12-11-2026', 'Rapido', 'Dispatch Engine', 'Proximity Dispatch & Captain Matching Engine', 'Core / Algorithm', 'Haversine formula based proximity lookup within 5KM radius, broadcast ride invitations, auto-assignment on first acceptance.', 'DispatchService, Haversine spatial SQL query, broadcast queues.', 'DispatchService.php, RideController.php', 'Completed'],
    ['26', '12-11-2026', 'Rapido', 'Rider Telemetry', 'Live Driver Tracking & ETA Computation', 'Mobile / Tracking', 'Rider tracking screen API returning driver latitude, longitude, bearing angle, and dynamic ETA in minutes.', 'TelemetryController@trackDriver, dynamic distance calculation.', 'TelemetryController.php, routes/api.php', 'Completed'],
    ['27', '12-11-2026', 'Rapido', 'Payment Gateway', 'Telebirr & CBE Payment Integration', 'Payments / Gateway', 'Integration of Ethiopian national payment channels (Telebirr USSD/Web and Commercial Bank of Ethiopia) for ride fares.', 'PaymentController, TelebirrService, webhook verification.', 'PaymentController.php, TelebirrService.php', 'Completed'],
    ['28', '13-11-2026', 'Rapido', 'Passenger Mobile', 'Module 1: User Auth, Profile & OTP Verification', 'User Mobile / Auth', 'Passenger mobile onboarding: Phone number submission, OTP generation and verification, JWT token issuance, profile creation.', 'UserAuthController (sendOtp, verifyOtp, profile), JWTSubject implementation.', 'UserAuthController.php, routes/api.php, User.php', 'Completed'],
    ['29', '13-11-2026', 'Rapido', 'Passenger Mobile', 'Module 2: Map Geocoding & Addis Ababa Fares', 'User Mobile / Map', 'Location search autocomplete, reverse geocoding, route path polyline, Addis Ababa zone-based base fare computation.', 'UserMapController (geocode, routePath, estimateFare), zone polygons.', 'UserMapController.php, routes/api.php', 'Completed'],
    ['30', '13-11-2026', 'Rapido', 'Passenger Mobile', 'Module 3: Instant Ride Request & Radar Dispatch', 'User Mobile / Booking', 'Instant ride request creation, nearby captain radar broadcast, ride status polling, cancellation with reason.', 'UserRideController (createRide, cancelRide, status), radar state engine.', 'UserRideController.php, routes/api.php, Ride.php', 'Completed'],
    ['31', '14-11-2026', 'Rapido', 'Admin Portal Branding', 'Dashboard Rebranding & Login Page Security', 'Admin / UI', 'Dashboard brand name "Rapido" update kiya. Login page se pre-filled test email remove kiya aur demo credentials box completely delete kiya.', 'login.blade.php brand update, demo credentials deletion.', 'login.blade.php, tests/Feature/DashboardTest.php', 'Completed'],
    ['32', '14-11-2026', 'Rapido', 'Notification Center', 'Notification Details Modal & 404 Resolution', 'Admin / Notifications', 'Notification dropdown me Open button par aane wale 404 error ko resolve kiya. Industry-standard Notification Detail Modal (#notificationDetailModal) create kiya.', 'NotificationController@show, resolveActionTarget routing, modal UI.', 'NotificationController.php, app.blade.php, routes/web.php', 'Completed'],
    ['33', '14-11-2026', 'Runtime', 'Dealership Policies', 'Somya Group Dealership Master Policies Setup', 'HRMS / Policies', 'Somya Group ke business units ke liye Shift policies (Showroom 09:30-18:30, Workshop 09:00-18:00), Sunday Week-off, Leave Types (CL, SL, EL) configure kiye.', 'Shift, ShiftPolicy, WeekOffPolicy, LeaveType, LeavePolicy models automation.', 'Shift.php, LeavePolicy.php, AttendanceSetting.php', 'Completed'],
    ['34', '14-11-2026', 'Runtime', 'Automobile Payroll', 'Standard Automobile Dealership CTC Rules', 'HRMS / Payroll', 'Automobile dealership standard CTC salary structure: Basic (50%), HRA (20%), Special Allowance (30%) aur statutory deductions (PF, ESI, PT, TDS).', 'SalaryStructure percentage rules, SalaryComponent linking.', 'SalaryStructure.php, SalaryComponent.php', 'Completed'],
    ['35', '14-11-2026', 'Runtime', 'Data Migration', 'Somya Group 1,504 Employees Data Migration', 'Data / Migration', 'Indore Sales (315), Indore Workshop (432), Somya Wheels (176), Somya Vehicle Solutions (282), Somya Service (281), Jawa (18) ka complete data import.', 'PhpSpreadsheet parsing, transactional rollback safety, biometric code mapping.', 'execute_import_indore_sales.php, updated_all_employee_details.xlsx', 'Completed'],
    ['36', '16-11-2026', 'Runtime', 'Dealership Restructuring', '6 Core Legal Dealership Entities Setup', 'Master / Architecture', 'User request anusar 6 legal entities setup: Somya Vehicles, Somya Vehicles Rau, Somya Autocar, Somya Wheels, Somya Vehicle Solution, Somya Autolink.', 'Business::create with auto-generated BUS0001-BUS0006, GSTIN and PAN mapping.', 'Business.php, create_6_businesses_and_hrs.php', 'Completed'],
    ['37', '16-11-2026', 'Runtime', 'Branch Hierarchy', 'Sales & Service Branch Location Master', 'Setup / Org', 'Har business ke andar Sales aur Service distinct locations create kiye gaye (Indore Sales, Indore Service, Rau Sales, Rau Service, Bhopal Sales, Misrod Service).', 'Location::create with business_id foreign key, department & designation master.', 'Location.php, Department.php, Designation.php', 'Completed'],
    ['38', '16-11-2026', 'Runtime', 'HR Access & RBAC', 'HR Manager Role & 61 Operational Permissions', 'Security / RBAC', 'HR operations ke liye HR Manager role create kiya gaya aur 61 permissions grant ki gayi. HR managers ke accounts create kiye: Imran, Varsha, Neha.', 'Spatie Role::firstOrCreate, Permission::syncPermissions, accessibleBusinesses relation.', 'create_6_businesses_and_hrs.php, Role.php', 'Completed'],
    ['39', '14-11-2026', 'Rapido', 'Passenger Mobile', 'Module 4: Advance Scheduled Reservations (APIs 24-27)', 'User Mobile / Schedule', 'Advance Scheduled Booking (ETR-SCHED-XX, 30m dispatch guarantee), Scheduled Reservations Queue List, Reschedule Pickup Date & Time, Cancel Reservation.', 'UserScheduleController (scheduleReservation, scheduledList, reschedule, cancelScheduled), migrations for scheduled ride fields.', 'UserScheduleController.php, Ride.php, routes/api.php', 'Completed'],
    ['40', '16-11-2026', 'Rapido', 'Passenger Mobile', 'Module 5: Parcel Logistics & Dual-OTP Delivery (APIs 28-36)', 'User Mobile / Parcels', 'Parcel Distance Matrix & Polyline, Package Categories, Create Order with Dual-OTP, Cancel Order, Live Parcel Tracking, Public Web Tracking URL, POD Slip, Tax Invoice PDF, Rating.', 'UserParcelController (routeMatrix, bookOrder, cancelOrder, trackOrder, generateShareLink, podSlip, invoicePdf), migration for parcels table.', 'UserParcelController.php, Parcel.php, routes/api.php', 'Completed'],
    ['41', '16-11-2026', 'Rapido', 'Passenger Mobile', 'Module 6: User Profile & Saved Favorite Addresses (APIs 37-42)', 'User Mobile / Profile', 'Get User Profile & Wallet Snapshot, Update Profile, Upload User Avatar Picture (multipart/form-data), Get Saved Favorite Addresses, Add/Delete Saved Address.', 'UserProfileController (show, update, uploadAvatar, getSavedAddresses, addSavedAddress, deleteSavedAddress), migration for user_saved_addresses table.', 'UserProfileController.php, UserSavedAddress.php, routes/api.php', 'Completed'],
    ['42', '16-11-2026', 'Rapido', 'Passenger Mobile', 'Module 6: Wallet Top-Up & Razorpay Gateway (APIs 43-45)', 'User Mobile / Wallet', 'Initiate Wallet Top-up Order with Razorpay, Verify Payment Signature & Credit Wallet Balance, Get Wallet Passbook & Transaction Statements.', 'UserWalletController (initiateTopup, verifyTopup, transactions), user_wallet_transactions table, UserWalletTransaction model.', 'UserWalletController.php, UserWalletTransaction.php, routes/api.php', 'Completed'],
    ['43', '16-11-2026', 'Rapido', 'Passenger Mobile', 'Module 7: Orders History & Session Recovery (APIs 46-47)', 'User Mobile / Recovery', 'Cold-Start Session Recovery Engine (active ride & parcel detection on launch to re-sync WebSockets), Tabbed Orders & Rides History (dual tabbed Rides/Parcels).', 'UserOrderHistoryController (activeBookings, history), queries on Ride & Parcel models.', 'UserOrderHistoryController.php, routes/api.php', 'Completed'],
    ['44', '16-11-2026', 'Rapido', 'Passenger Mobile', 'Module 8: Safety & Transit Insurance Claims (APIs 48-50)', 'User Mobile / Safety', 'Share Live Trip with Emergency Contacts via SMS, File ₹5,000 Transit Protection Insurance Claim (auto CLM-XXXX code), Check Claim Status.', 'UserSafetyInsuranceController (shareTrip, fileClaim, claimStatus), insurance_claims table, InsuranceClaim model.', 'UserSafetyInsuranceController.php, InsuranceClaim.php, routes/api.php', 'Completed'],
    ['45', '16-11-2026', 'Rapido', 'Passenger Mobile', 'Module 9: Notifications & Support Helpdesk (APIs 51-55)', 'User Mobile / Support', 'User Notifications & In-App Promotions, Mark Notification as Read, Categorized Support FAQs, Submit Support Ticket (TCK-XXXX), Upload Evidence Photo [100% Contract Complete].', 'UserSupportNotificationController (getNotifications, markNotificationAsRead, getFaqs, createTicket, uploadEvidence), user_notifications, user_support_tickets tables.', 'UserSupportNotificationController.php, UserSupportTicket.php, routes/api.php', 'Completed'],
];

foreach ($midNovRapido as $r) {
    $fullMonthRows[] = $r;
}

// Phase 3: 17-30 Nov (Sprint 2 - Rows 75 to 104)
// Let's re-number sequential serial numbers for the Full Month sheet from 1 to Count
$fullMonthNumbered = [];
$idx = 1;
foreach ($fullMonthRows as $row) {
    $row[0] = (string) $idx++;
    $fullMonthNumbered[] = $row;
}
foreach ($sprint2Rows as $row) {
    $row[0] = (string) $idx++;
    $fullMonthNumbered[] = $row;
}

echo "Total full month tasks compiled: " . count($fullMonthNumbered) . "\n";
echo "Total sprint 2 tasks compiled: " . count($sprint2Rows) . "\n";

// Function to generate the Styled Sheet XML
function generateWorksheetXml($bannerTitle, $rows, $hasStatus = true) {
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

// Function to generate Summary Sheet XML
function generateSummarySheetXml($fullRows) {
    // Calculate Project Metrics
    $counts = [];
    foreach ($fullRows as $r) {
        $proj = $r[2] ?: 'Other';
        if (!isset($counts[$proj])) {
            $counts[$proj] = 0;
        }
        $counts[$proj]++;
    }

    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <cols>
        <col min="1" max="1" width="8" customWidth="1"/>
        <col min="2" max="2" width="28" customWidth="1"/>
        <col min="3" max="3" width="22" customWidth="1"/>
        <col min="4" max="4" width="20" customWidth="1"/>
        <col min="5" max="5" width="20" customWidth="1"/>
    </cols>
    <sheetData>
        <row r="1" ht="34" customHeight="1">
            <c r="A1" s="2" t="inlineStr"><is><t>Monthly Executive Summary | November 2026 | All Projects</t></is></c>
            <c r="B1" s="2"/><c r="C1" s="2"/><c r="D1" s="2"/><c r="E1" s="2"/>
        </row>
        <row r="2" ht="26" customHeight="1">
            <c r="A2" s="1" t="inlineStr"><is><t>#</t></is></c>
            <c r="B2" s="1" t="inlineStr"><is><t>Project Name</t></is></c>
            <c r="C2" s="1" t="inlineStr"><is><t>Total Tasks Delivered</t></is></c>
            <c r="D2" s="1" t="inlineStr"><is><t>Date Range Active</t></is></c>
            <c r="E2" s="1" t="inlineStr"><is><t>Completion Status</t></is></c>
        </row>';

    $datesMap = [
        'Rapido' => '10/11/26 - 30/11/26',
        'Runtime' => '14/11/26 - 17/11/26',
        'Jeevan Setu' => '17/11/26 - 18/11/26',
        'Marksmen' => '01/11/26 - 09/11/26',
        'Heal International' => '30/11/2026',
    ];

    $rowNum = 3;
    $i = 1;
    $totalTasks = 0;
    foreach ($counts as $proj => $cnt) {
        $totalTasks += $cnt;
        $cellStyle = ($rowNum % 2 === 1) ? '0' : '5';
        $dateRange = $datesMap[$proj] ?? 'November 2026';
        $xml .= '<row r="' . $rowNum . '" ht="28" customHeight="1">';
        $xml .= '<c r="A' . $rowNum . '" s="4" t="n"><v>' . $i++ . '</v></c>';
        $xml .= '<c r="B' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($proj) . '</t></is></c>';
        $xml .= '<c r="C' . $rowNum . '" s="4" t="n"><v>' . $cnt . '</v></c>';
        $xml .= '<c r="D' . $rowNum . '" s="4" t="inlineStr"><is><t>' . htmlspecialchars($dateRange) . '</t></is></c>';
        $xml .= '<c r="E' . $rowNum . '" s="3" t="inlineStr"><is><t>100% Completed</t></is></c>';
        $xml .= '</row>';
        $rowNum++;
    }

    // Total Row
    $xml .= '<row r="' . $rowNum . '" ht="30" customHeight="1">';
    $xml .= '<c r="A' . $rowNum . '" s="1" t="inlineStr"><is><t>TOTAL</t></is></c>';
    $xml .= '<c r="B' . $rowNum . '" s="1" t="inlineStr"><is><t>All 5 Active Projects</t></is></c>';
    $xml .= '<c r="C' . $rowNum . '" s="1" t="n"><v>' . $totalTasks . '</v></c>';
    $xml .= '<c r="D' . $rowNum . '" s="1" t="inlineStr"><is><t>01/11/26 - 30/11/26</t></is></c>';
    $xml .= '<c r="E' . $rowNum . '" s="1" t="inlineStr"><is><t>100% Verified</t></is></c>';
    $xml .= '</row>';

    $xml .= '</sheetData>
    <mergeCells count="1"><mergeCell ref="A1:E1"/></mergeCells>
</worksheet>';
    return $xml;
}

// 3. Package XLSX Workbook
$xlsxPath = $reportsDir . '/November_2026_Complete_Work_Report.xlsx';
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
    <Override PartName="/xl/worksheets/sheet3.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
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
    <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet3.xml"/>
    <Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

    // xl/workbook.xml
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="Full Month (01-30 Nov)" sheetId="1" r:id="rId1"/>
        <sheet name="Sprint 2 (17-30 Nov)" sheetId="2" r:id="rId2"/>
        <sheet name="Executive Summary" sheetId="3" r:id="rId3"/>
    </sheets>
</workbook>');

    // xl/styles.xml (Executive Palette matching user screenshot)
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

    // Sheet 1: Full Month
    $sheet1Xml = generateWorksheetXml(
        'Work Report | Complete Month: November 2026 | Projects: Rapido, Runtime, Jeevan Setu, Marksmen & Heal International | Dates: 01/11/26 - 30/11/26',
        $fullMonthNumbered
    );
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);

    // Sheet 2: Sprint 2 (17-30 Nov) - Exactly matching screenshot title & layout
    $sheet2Xml = generateWorksheetXml(
        'Work Report | Projects: Rapido, Runtime, Jeevan Setu & Heal International | Dates: 17/11/26 - 30/11/26',
        $sprint2Rows
    );
    $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);

    // Sheet 3: Executive Summary
    $sheet3Xml = generateSummarySheetXml($fullMonthNumbered);
    $zip->addFromString('xl/worksheets/sheet3.xml', $sheet3Xml);

    $zip->close();
    echo "SUCCESS: Full Month XLSX generated at $xlsxPath\n";
} else {
    echo "FAILED to create zip\n";
}

// 4. Save CSV version of Full Month
$csvPath = $reportsDir . '/November_2026_Complete_Work_Report.csv';
$fp = fopen($csvPath, 'w');
fputcsv($fp, ['S.No.', 'Date', 'Project', 'Module', 'Feature / Task', 'Category', 'Work Description / Details', 'Key Changes & Technical Implementation', 'Files Modified / Created', 'Status']);
foreach ($fullMonthNumbered as $row) {
    fputcsv($fp, $row);
}
fclose($fp);
echo "SUCCESS: Full Month CSV generated at $csvPath\n";

// 5. Also copy to rapido-dashboard public/reports so it is downloadable from both projects
$rapidoReportsDir = 'C:/laragon/www/rapido-dashboard/public/reports';
if (is_dir($rapidoReportsDir)) {
    copy($xlsxPath, $rapidoReportsDir . '/November_2026_Complete_Work_Report.xlsx');
    copy($csvPath, $rapidoReportsDir . '/November_2026_Complete_Work_Report.csv');
    echo "SUCCESS: Copied to rapido-dashboard reports directory.\n";
}

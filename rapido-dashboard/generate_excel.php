<?php

$dir = __DIR__ . '/public/reports';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$todayDate = '14/11/26';

// Exact data matching user's uploaded screenshot
$data = [
    [
        's_no' => 1,
        'date' => '10-11-2026',
        'module' => 'Project Bootstrap',
        'feature' => 'Laravel 12 Setup & MySQL DB',
        'category' => 'Backend / DB',
        'desc' => 'Etiop Rapido ke liye Laravel setup aur phpMyAdmin repaid-dashboard database connect kiya.',
        'tech' => '.env bind, bootstrap redirection, Laragon vhost setup.',
        'files' => '.env, bootstrap/app.php, config/database.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 2,
        'date' => '10-11-2026',
        'module' => 'Auth & Security',
        'feature' => 'Admin Login, Logout & Session',
        'category' => 'Auth / Security',
        'desc' => 'Email/Password validation, Remember Me, inactive account login block.',
        'tech' => 'AuthController@login, session fixation protection enforce ki.',
        'files' => 'AuthController.php, login.blade.php, web.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 3,
        'date' => '10-11-2026',
        'module' => 'Account Security',
        'feature' => 'Password Change & Profile Edit',
        'category' => 'Auth / Profile',
        'desc' => 'Logged-in admin ke profile update aur current password verify karke password change.',
        'tech' => 'current_password rule, bcrypt hashing security.',
        'files' => 'AuthController.php, profile.blade.php, change-password.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 4,
        'date' => '10-11-2026',
        'module' => 'Users (Riders)',
        'feature' => 'Customers CRUD & Status Toggle',
        'category' => 'Users / CRUD',
        'desc' => 'Passengers add, edit, view, delete aur status (Active/Inactive) toggle system.',
        'tech' => 'UserController resource routes, self-delete restriction.',
        'files' => 'UserController.php, User.php, users/*.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 5,
        'date' => '10-11-2026',
        'module' => 'Captains & Fleet',
        'feature' => 'Drivers Fleet CRUD & Vehicle Specs',
        'category' => 'Fleet / Management',
        'desc' => 'Captains onboard (Bike, Auto, Car, Taxi), plate number, license aur star ratings.',
        'tech' => 'DriverController, unique plate/license validation.',
        'files' => 'DriverController.php, Driver.php, drivers/*.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 6,
        'date' => '10-11-2026',
        'module' => 'Compliance',
        'feature' => 'Document Upload & Verification',
        'category' => 'Fleet / Documents',
        'desc' => 'License aur Vehicle Bolo upload, Verified/Pending/Rejected status toggle.',
        'tech' => 'File upload to public disk, storage:link linked.',
        'files' => 'DriverController.php, drivers/show.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 7,
        'date' => '10-11-2026',
        'module' => 'Ride Bookings',
        'feature' => 'Trip Lifecycle & ETB Fares',
        'category' => 'Trips / Settlement',
        'desc' => 'Addis Ababa routes, distance (KM), fare (ETB), Telebirr/CBE payment.',
        'tech' => 'RideController, auto RAP-XXXXX trip code generator.',
        'files' => 'RideController.php, Ride.php, rides/*.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 8,
        'date' => '10-11-2026',
        'module' => 'Operations Dashboard',
        'feature' => 'Real-Time KPI Statistics & Analytics',
        'category' => 'UI / Analytics',
        'desc' => 'Live counters (Customers, Captains, 80% Fleet, Revenue, Vehicle breakdown).',
        'tech' => 'DashboardController@index aggregate queries.',
        'files' => 'DashboardController.php, dashboard.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 9,
        'date' => '10-11-2026',
        'module' => 'Data Export Engine',
        'feature' => 'Multi-Module Streamed CSV & Excel',
        'category' => 'Leads / Export',
        'desc' => 'Users, Drivers, Rides dynamic CSV exports aur master report download.',
        'tech' => 'Symfony StreamedResponse aur fputcsv streaming engine.',
        'files' => 'ReportController.php, UserController.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 10,
        'date' => '12-11-2026',
        'module' => 'Live Alerts & Center',
        'feature' => 'Dynamic Notification System & Push Broadcast',
        'category' => 'Notifications',
        'desc' => 'Database-backed live notification center, AJAX read/unread toggle, mark all read, live floating toast alerts, custom slim scrollbar aur backend push broadcast.',
        'tech' => 'AppNotification model & migration, NotificationController, ViewComposer for unread badge, AJAX endpoints, live toast alerts.',
        'files' => 'NotificationController.php, AppNotification.php, notifications/index.blade.php, layouts/app.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 11,
        'date' => '10-11-2026',
        'module' => 'UI / UX Theme',
        'feature' => 'Red & White Theme & Full-Width Grid',
        'category' => 'UI / Responsive',
        'desc' => 'Brand Red (#DC2626) & White theme, edge-to-edge layout khali space cover kiya.',
        'tech' => 'CSS variables, 100% full-width responsive layout.',
        'files' => 'layouts/app.blade.php, dashboard.blade.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 12,
        'date' => '10-11-2026',
        'module' => 'Quality Assurance',
        'feature' => 'Automated Feature & Unit Test Suite',
        'category' => 'QA / Testing',
        'desc' => 'Login, Inactive Lock, User/Driver CRUD, Verification, CSV exports tests.',
        'tech' => '12 automated feature tests pass (49 assertions, 100%).',
        'files' => 'tests/Feature/DashboardTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 13,
        'date' => '10-11-2026',
        'module' => 'Database Seeding',
        'feature' => 'Addis Ababa Demo Fleet & Trips',
        'category' => 'Database / Seeders',
        'desc' => 'Presentation demo data (1 Admin, 5 Passengers, 5 Captains, 8 Trips).',
        'tech' => 'Addis Ababa routes, Ethiopian Birr fares populate kiye.',
        'files' => 'database/seeders/DatabaseSeeder.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 14,
        'date' => '12/11/26',
        'module' => 'Driver Onboarding & KYC',
        'feature' => 'Captain Document Verification & KYC Approvals (Screen 04-06)',
        'category' => 'Mobile Backend / KYC',
        'desc' => 'Captain 4 mandatory documents (Aadhaar, Driving License, Vehicle RC, Live Selfie) verification view panel banaya. Web Admin Dashboard me 1-click Approve/Reject decision aur dedicated KYC Approvals menu add kiya.',
        'tech' => 'DriverProfileController@uploadDocument, DriverKycController, Web Admin kyc_approvals.blade.php, drivers/show.blade.php document viewer.',
        'files' => 'DriverProfileController.php, drivers/show.blade.php, drivers/kyc_approvals.blade.php, routes/api.php, routes/web.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 15,
        'date' => '12/11/26',
        'module' => 'Vehicle Fleet Management',
        'feature' => 'Multi-Vehicle Management & Active Switch (Screen 16)',
        'category' => 'Mobile Backend / Fleet',
        'desc' => 'Registered vehicles list (GET), Secondary vehicle registration (POST: Category, Model, Plate), Switch active vehicle indicator (PATCH) aur secondary vehicle remove (DELETE) with active vehicle auto-fallback rule.',
        'tech' => 'DriverVehicleController (index, store, update, destroy, setActive), DriverVehicle model, migration & active vehicle safety rule.',
        'files' => 'DriverVehicleController.php, DriverVehicle.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 16,
        'date' => '12/11/26',
        'module' => 'Wallet & Earnings',
        'feature' => 'Wallet Balance & Weekly Earnings Bar Chart (Screen 17)',
        'category' => 'Mobile Backend / Finance',
        'desc' => 'Live driver wallet balance, today shift earnings, today delivery count, daily earnings bar chart, peak earnings highlight aur average per-drop metrics return karne wali APIs banayi.',
        'tech' => 'DriverWalletController@balance, DriverWalletController@earningsChart, DriverWallet model & migration.',
        'files' => 'DriverWalletController.php, DriverWallet.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 17,
        'date' => '12/11/26',
        'module' => 'Instant Cashouts',
        'feature' => 'Cashout Payout via Banking Gateway (Screen 18)',
        'category' => 'Mobile Backend / Payouts',
        'desc' => 'Driver Instant Cashout payout request (Tap "Transfer Now"), minimum 100 ETB rule, wallet auto-debit, instant IMPS/UPI gateway dispatch, transaction passbook log aur Web Admin notification alert add kiya.',
        'tech' => 'DriverWalletController@cashout, CashoutRequest model, WalletTransaction logging, AppNotification web admin push.',
        'files' => 'DriverWalletController.php, CashoutRequest.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 18,
        'date' => '12/11/26',
        'module' => 'Banking & Payout Accounts',
        'feature' => 'Bank Accounts Link, List & Remove (Screen 19)',
        'category' => 'Mobile Backend / Banking',
        'desc' => 'Linked bank accounts list (GET), Save new bank account (POST: HDFC/CBE, Account Number, IFSC) with masked security (••••7890), aur primary/secondary bank remove (DELETE) with numeric & string ID support.',
        'tech' => 'DriverWalletController (getBankAccounts, addBankAccount, deleteBankAccount), BankAccount model, primary account auto-balance.',
        'files' => 'DriverWalletController.php, BankAccount.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 19,
        'date' => '12/11/26',
        'module' => 'Financial Statements',
        'feature' => 'Monthly Earnings Statement & Printable PDF (Screen 20)',
        'category' => 'Mobile Backend / Reports',
        'desc' => 'Monthly breakdown statement API (Gross earnings, 15% platform commission deduction, milestone bonuses, tips, net payout) aur branded printable PDF statement web view banaya.',
        'tech' => 'DriverWalletController@statement, DriverWalletController@printStatement, driver_statement.blade.php with print/save as PDF styles.',
        'files' => 'DriverWalletController.php, resources/views/reports/driver_statement.blade.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 20,
        'date' => '12/11/26',
        'module' => 'Digital Passbook',
        'feature' => 'Wallet Transaction History Passbook (Screen 21)',
        'category' => 'Mobile Backend / Passbook',
        'desc' => 'Wallet transaction passbook entries (Rides credits, milestone incentives, cashout debits, commission fees) dynamic pagination (page & limit) aur credit/debit filter ke saath render kiye.',
        'tech' => 'DriverWalletController@transactions, WalletTransaction model & migration, dynamic pagination metadata.',
        'files' => 'DriverWalletController.php, WalletTransaction.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 21,
        'date' => '12/11/26',
        'module' => 'Incentives & Targets',
        'feature' => 'Daily Milestone Targets & Reward Claim (Screen 22)',
        'category' => 'Mobile Backend / Gamification',
        'desc' => 'Milestone target tiers (Tier 1 +100 ETB for 4 trips, Tier 2 +250 ETB for 8 trips, Tier 3 +450 ETB for 12 trips), live trip progress tracker aur 1-click reward claim directly into driver wallet passbook.',
        'tech' => 'DriverIncentiveController@dailyTargets, DriverIncentiveController@claimTier, IncentiveTier & DriverIncentiveClaim models & migrations.',
        'files' => 'DriverIncentiveController.php, IncentiveTier.php, DriverIncentiveClaim.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 22,
        'date' => '12/11/26',
        'module' => 'Driver Performance',
        'feature' => 'Captain Performance Ratings & Star Feedback (Screen 23)',
        'category' => 'Mobile Backend / Quality',
        'desc' => '4.90 overall star rating score, 98% on-time pickup rate, 99% completion rate, driver badges (Top Rated, Punctual Pro, Clean & Safe) aur customer feedback reviews with tags fetch karne wali API banayi.',
        'tech' => 'DriverIncentiveController@ratings, Driver model rating calculation, badges aur dynamic customer feedback.',
        'files' => 'DriverIncentiveController.php, Driver.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 23,
        'date' => '12/11/26',
        'module' => 'Mobile API Suite Testing',
        'feature' => 'Comprehensive Postman Collection Suite Synchronization',
        'category' => 'QA / Postman Testing',
        'desc' => 'Etiop Captain Mobile App Postman Collection update kiya jisme Screen 01 se lekar Screen 23 tak ke sabhi live endpoints (Auth, Vehicles, Wallet, Cashout, Banks, Statement, Transactions, Incentives, Ratings) configure & 100% test kiye.',
        'tech' => 'Postman Collection v2.1 JSON schema, Bearer token dynamic variable mapping, automated PowerShell E2E test suites.',
        'files' => 'public/Etiop_Captain_APIs.postman_collection.json, test_bank_accounts.ps1, test_screen20_21.ps1, test_incentives_ratings.ps1',
        'status' => 'Completed',
    ],
    [
        's_no' => 24,
        'date' => '12/11/26',
        'module' => 'Support & Helpdesk',
        'feature' => 'Helpdesk FAQs & Ticket Submission (Screen 26)',
        'category' => 'Mobile Backend / Support',
        'desc' => 'Driver Helpdesk FAQ topics directory (GET), Submit issue support ticket with category & Trip ID (POST), aur previously submitted tickets status fetch karne wali API banayi.',
        'tech' => 'DriverSupportController (faqs, submitTicket, tickets), SupportFaq & SupportTicket models, AppNotification alert to Web Admin.',
        'files' => 'DriverSupportController.php, SupportFaq.php, SupportTicket.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 25,
        'date' => '12/11/26',
        'module' => 'Expense Ledger',
        'feature' => 'Driver Daily Expense Ledger & Costing (Screen 27)',
        'category' => 'Mobile Backend / Tools',
        'desc' => 'Daily driver expense ledger records & monthly summary (Total, Fuel, Toll, Maintenance) (GET) aur Log custom expense entry (POST: Fuel, Toll, Maintenance) API banayi.',
        'tech' => 'DriverLedgerController (index, store), DriverExpense model, monthly category-wise aggregation.',
        'files' => 'DriverLedgerController.php, DriverExpense.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 26,
        'date' => '12/11/26',
        'module' => 'Safety & Emergency SOS',
        'feature' => 'Emergency Contacts & Real-Time SOS Telemetry (Screen 28)',
        'category' => 'Mobile Backend / Safety',
        'desc' => '24x7 Etiop Roadside Assistance & Police contacts directory (GET) aur Real-time emergency SOS telemetry broadcast with GPS, battery level, trip ID & live control room dispatch (POST) API banayi.',
        'tech' => 'DriverSafetyController (emergencyContacts, triggerSos), SosAlert model, real-time Web Admin notification alert & driver live GPS update.',
        'files' => 'DriverSafetyController.php, SosAlert.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 27,
        'date' => '12/11/26',
        'module' => 'Captain Settings',
        'feature' => 'Logout, Token Unbind & Store Compliant Account Deletion (Screen 29)',
        'category' => 'Mobile Backend / Settings',
        'desc' => 'Driver logout & device FCM push token unbinding (POST) aur Google Play & Apple App Store compliant in-app account deletion request with 30-day grace period, auto duty-offline & Web Admin notification alert (POST) API banayi.',
        'tech' => 'DriverAuthController (logout, deleteAccount), JWT session invalidation, FCM token nullification, AppNotification alert to Web Admin.',
        'files' => 'DriverAuthController.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 28,
        'date' => '12/11/26',
        'module' => 'Real-Time Socket & Push Events',
        'feature' => 'Real-Time Sockets: ride.incoming, scheduled.rescheduled, scheduled.departure_alert',
        'category' => 'Mobile Backend / Sockets',
        'desc' => 'Document ke Real-Time Socket Events section ke teeno events (ride.incoming 15s Radar popup alert, scheduled.rescheduled real-time pickup reschedule sync, scheduled.departure_alert 30-45m advance departure alert) ke liye Laravel Broadcast Events, SSE stream aur simulation test suite build kiya.',
        'tech' => 'RideIncomingEvent, ScheduledRescheduledEvent, ScheduledDepartureAlertEvent, DriverRealtimeEventController, Server-Sent Events stream, AppNotification push logging.',
        'files' => 'app/Events/*.php, DriverRealtimeEventController.php, routes/api.php, public/Etiop_Captain_APIs.postman_collection.json',
        'status' => 'Completed',
    ],
    [
        's_no' => 29,
        'date' => '13/11/26',
        'module' => 'Admin KYC Compliance',
        'feature' => 'Admin Bank Account KYC Approval & Decision Audit (P2 Phase 1)',
        'category' => 'Admin / Compliance',
        'desc' => 'Driver bank account KYC approval/rejection panel web & API implementation. Admin 1-click verify, mandatory rejection reason, idempotency check, unverified bank cashout blockage aur action decision audit trail.',
        'tech' => 'BankAccount model (status, is_verified, actioned_by, rejection_reason), DriverWalletController cashout guard check, migration for KYC fields.',
        'files' => 'BankAccount.php, DriverWalletController.php, migrations/*_add_kyc_fields_to_bank_accounts_table.php, AdminBankAccountKycTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 30,
        'date' => '13/11/26',
        'module' => 'Security Hardening',
        'feature' => 'Driver Realtime Event Simulator Production Protection',
        'category' => 'Security / Audit',
        'desc' => 'Driver realtime simulation endpoint (/api/v1/driver/realtime/simulate) ko production environments me block kiya. Only authorized local/testing access allowed, ordinary driver notifications manipulation strictly prevented.',
        'tech' => 'DriverRealtimeEventController environment check, 403 Forbidden on production, automated security tests.',
        'files' => 'DriverRealtimeEventController.php, routes/api.php, DriverApiFoundationTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 31,
        'date' => '13/11/26',
        'module' => 'User Mobile App Auth',
        'feature' => 'User Mobile Auth & Onboarding Engine (APIs 01 - 06)',
        'category' => 'User Mobile / Auth',
        'desc' => 'Etiop Passenger Mobile App ke liye Module 1 Authentication & Onboarding APIs: Send OTP (API 01), Verify OTP & Issue JWT (API 02), Register New Account (API 03), Token Refresh (API 04), Logout & FCM Revocation (API 05), Permanent Account Deletion (API 06) with multi-guard token isolation.',
        'tech' => 'UserAuthController, User model JWT claims (guard: user-api), EnsureTokenGuard middleware, migration for mobile app user fields.',
        'files' => 'UserAuthController.php, User.php, ApiResponseTrait.php, EnsureTokenGuard.php, routes/api.php, UserMobileAuthTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 32,
        'date' => '13/11/26',
        'module' => 'User Mobile Geolocation',
        'feature' => 'Home Screen & Geolocation Transit Services (APIs 07 - 11)',
        'category' => 'User Mobile / Geolocation',
        'desc' => 'Passenger Mobile App Module 2: Check Operational Cities & Geo-fencing (API 07: Bhopal, Indore, Ujjain, Dewas), Live City Fleet Telemetry (API 08: Bike, Auto, Cab, Courier counts), Pre-Configured Popular City Routes (API 09), Address & Landmark Autocomplete Search (API 10), Reverse Geocoding with Haversine nearest landmark resolver (API 11).',
        'tech' => 'UserHomeController, Haversine geo distance algorithms, live driver telemetry queries, strict coordinate validators, standard contract response envelope.',
        'files' => 'UserHomeController.php, routes/api.php, UserMobileHomeTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 33,
        'date' => '13/11/26',
        'module' => 'User Mobile Ride Booking',
        'feature' => 'Fare Breakdown Engine & Instant Ride Booking (APIs 12 - 15)',
        'category' => 'User Mobile / Rides',
        'desc' => 'Multi-category fare breakdown calculator for Bike Taxi, Auto, Cab Comfort & Commercial Taxi (API 12), Promotional coupon validator ETIOPRIDE (API 13), Instant Ride Booking with radar broadcast & 4-digit start OTP (API 14), Active search cancellation with reason (API 15).',
        'tech' => 'UserRideController (fareEstimate, validatePromo, bookInstant, cancelSearch), Ride model schema extension (pickup/drop coordinates, service types, durations).',
        'files' => 'UserRideController.php, Ride.php, migrations/*_add_user_ride_booking_fields_and_sos_table.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 34,
        'date' => '13/11/26',
        'module' => 'User Mobile Live Trips & Safety',
        'feature' => 'Live Trip Telemetry, In-App Chat, SOS & Tax Invoice PDF (APIs 16 - 23)',
        'category' => 'User Mobile / Telemetry',
        'desc' => 'Active trip state with assigned driver snapshot (API 16), Real-time telemetry stream (API 17), Driver location polling fallback (API 18), In-app rider-driver chat history & sending (APIs 19, 20), Emergency 24x7 SOS broadcast telemetry (API 21), 1-5 star driver rating & tips (API 22), Digital Tax Invoice raw PDF stream generator (API 23).',
        'tech' => 'UserRideController, TripChat integration, UserSosAlert model, binary PDF stream generator (%PDF-1.4), 118 automated feature tests passing.',
        'files' => 'UserRideController.php, UserSosAlert.php, TripChat.php, UserMobileRideTest.php, routes/api.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 35,
        'date' => '13/11/26',
        'module' => 'User Postman & QA Suite',
        'feature' => 'Etiop User Mobile App Postman Collection & Automated E2E Suite',
        'category' => 'QA / Testing',
        'desc' => 'Passenger Mobile Application ke Modules 1, 2, 3 ke sabhi 23 APIs ke liye complete Postman Collection (v2.1) aur Environment create kiye with automatic JWT token & bookingId saving scripts. Automated PowerShell E2E live test script (18 test steps) build & executed.',
        'tech' => 'Etiop_User_Mobile_APIs.postman_collection.json, Etiop_User_Mobile.postman_environment.json, test_user_mobile_api.ps1 with 18 automated HTTP assertions.',
        'files' => 'public/Etiop_User_Mobile_APIs.postman_collection.json, public/Etiop_User_Mobile.postman_environment.json, test_user_mobile_api.ps1',
        'status' => 'Completed',
    ],
    [
        's_no' => 36,
        'date' => '14/11/26',
        'module' => 'Admin Portal Branding',
        'feature' => 'Dashboard Rebranding & Login Page Security',
        'category' => 'Admin / UI & Security',
        'desc' => 'Dashboard brand name "Rapido" update kiya. Login page se pre-filled test email remove kiya aur demo credentials box ko completely delete kiya secure production standard ke anusar.',
        'tech' => 'resources/views/auth/login.blade.php brand update, demo box removal, automated test assertion sync.',
        'files' => 'resources/views/auth/login.blade.php, tests/Feature/DashboardTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 37,
        'date' => '14/11/26',
        'module' => 'Notification Center',
        'feature' => 'Notification Details Modal & 404 Resolution',
        'category' => 'Admin / Notifications',
        'desc' => 'Notification dropdown me Open button par aane wale 404 error ko resolve kiya. Industry-standard Notification Detail Modal (#notificationDetailModal) create kiya jo click par notification ki full information (Title, Message, Badge, Timestamp, Action Link) show karta hai, real-time unread counter update karta hai aur mobile deep-links (/driver/scheduled, /driver/trips/*) ko safely redirect karta hai.',
        'tech' => 'NotificationController@show, resolveActionTarget routing engine, Bootstrap 5 Notification Detail Modal, fallback web redirects, NotificationFeatureTest (124/124 tests passing).',
        'files' => 'app/Http/Controllers/NotificationController.php, resources/views/layouts/app.blade.php, resources/views/notifications/index.blade.php, resources/views/notifications/show.blade.php, routes/web.php, tests/Feature/NotificationFeatureTest.php',
        'status' => 'Completed',
    ],
    [
        's_no' => 38,
        'date' => '14/11/26',
        'module' => 'User Mobile Advance Schedule',
        'feature' => 'Advance Scheduled Reservations & Rescheduling Engine (APIs 24 - 27)',
        'category' => 'User Mobile / Schedule',
        'desc' => 'Passenger Mobile App Module 4: Advance Scheduled Booking (API 24: ETR-SCHED-XX, 30m dispatch guarantee, start OTP), Scheduled Reservations Queue List (API 25), Reschedule Pickup Date & Clock Time (API 26: with realtime alert sync), Cancel Scheduled Reservation without penalty (API 27).',
        'tech' => 'UserScheduleController (scheduleReservation, scheduledList, reschedule, cancelScheduled), migration for scheduled ride fields, UserMobileScheduleTest with 129 passing assertions, Postman collection v2.1 update.',
        'files' => 'UserScheduleController.php, Ride.php, migrations/*_add_scheduled_ride_fields_to_rides_table.php, routes/api.php, UserMobileScheduleTest.php, Etiop_User_Mobile_APIs.postman_collection.json, test_user_mobile_api.ps1',
        'status' => 'Completed',
    ],
];

// 1. Generate CSV with UTF-8 BOM so Excel opens it with zero character corruption
$csvFile = $dir . '/one_month_work_reports_etiop_rapido.csv';
$fp = fopen($csvFile, 'w');
fwrite($fp, "\xEF\xBB\xBF"); // UTF-8 BOM
fputcsv($fp, ['Project: Etiop Rapido - Ride Hailing Operations Dashboard | Date: ' . $todayDate], ',', '"', '\\');
fputcsv($fp, ['S.No.', 'Date', 'Module', 'Feature / Task', 'Category', 'Work Description / Details', 'Key Changes & Technical Implementation', 'Files Modified / Created', 'Status'], ',', '"', '\\');
foreach ($data as $row) {
    fputcsv($fp, [
        $row['s_no'],
        $row['date'],
        $row['module'],
        $row['feature'],
        $row['category'],
        $row['desc'],
        $row['tech'],
        $row['files'],
        $row['status'],
    ], ',', '"', '\\');
}
fclose($fp);

// 2. Generate Native OpenXML .xlsx
$zip = new ZipArchive();
$xlsxFile = $dir . '/one_month_work_reports_etiop_rapido.xlsx';
if ($zip->open($xlsxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
    // [Content_Types].xml
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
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
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

    // xl/workbook.xml
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="Work Report" sheetId="1" r:id="rId1"/>
    </sheets>
</workbook>');

    // xl/styles.xml
    $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="5">
        <font><name val="Calibri"/><sz val="11"/><color rgb="1E293B"/></font>
        <font><name val="Calibri"/><sz val="11"/><b/><color rgb="FFFFFF"/></font>
        <font><name val="Calibri"/><sz val="13"/><b/><color rgb="0F172A"/></font>
        <font><name val="Calibri"/><sz val="11"/><b/><color rgb="166534"/></font>
        <font><name val="Calibri"/><sz val="11"/><b/><color rgb="0F172A"/></font>
    </fonts>
    <fills count="6">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="1E293B"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="F1F5F9"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="DCFCE7"/></patternFill></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="F8FAFC"/></patternFill></fill>
    </fills>
    <borders count="2">
        <border><left/><right/><top/><bottom/><diagonal/></border>
        <border>
            <left style="thin"><color rgb="CBD5E1"/></left>
            <right style="thin"><color rgb="CBD5E1"/></right>
            <top style="thin"><color rgb="CBD5E1"/></top>
            <bottom style="thin"><color rgb="CBD5E1"/></bottom>
        </border>
    </borders>
    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="6">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
        <xf numFmtId="0" fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>
        <xf numFmtId="0" fontId="2" fillId="3" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
        <xf numFmtId="0" fontId="3" fillId="4" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>
        <xf numFmtId="0" fontId="4" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="top"/></xf>
        <xf numFmtId="0" fontId="0" fillId="5" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>
    </cellXfs>
</styleSheet>');

    // xl/worksheets/sheet1.xml
    $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <cols>
        <col min="1" max="1" width="8" customWidth="1"/>
        <col min="2" max="2" width="14" customWidth="1"/>
        <col min="3" max="3" width="24" customWidth="1"/>
        <col min="4" max="4" width="32" customWidth="1"/>
        <col min="5" max="5" width="20" customWidth="1"/>
        <col min="6" max="6" width="56" customWidth="1"/>
        <col min="7" max="7" width="56" customWidth="1"/>
        <col min="8" max="8" width="38" customWidth="1"/>
        <col min="9" max="9" width="16" customWidth="1"/>
    </cols>
    <sheetData>';

    // Row 1: Title Banner with Date
    $sheetXml .= '<row r="1" ht="32" customHeight="1">
        <c r="A1" s="2" t="inlineStr"><is><t>Project: Etiop Rapido - Ride Hailing Operations Dashboard | Date: ' . $todayDate . '</t></is></c>
        <c r="B1" s="2"/><c r="C1" s="2"/><c r="D1" s="2"/><c r="E1" s="2"/><c r="F1" s="2"/><c r="G1" s="2"/><c r="H1" s="2"/><c r="I1" s="2"/>
    </row>';

    // Row 2: Table Header
    $sheetXml .= '<row r="2" ht="26" customHeight="1">
        <c r="A2" s="1" t="inlineStr"><is><t>S.No.</t></is></c>
        <c r="B2" s="1" t="inlineStr"><is><t>Date</t></is></c>
        <c r="C2" s="1" t="inlineStr"><is><t>Module</t></is></c>
        <c r="D2" s="1" t="inlineStr"><is><t>Feature / Task</t></is></c>
        <c r="E2" s="1" t="inlineStr"><is><t>Category</t></is></c>
        <c r="F2" s="1" t="inlineStr"><is><t>Work Description / Details</t></is></c>
        <c r="G2" s="1" t="inlineStr"><is><t>Key Changes &amp; Technical Implementation</t></is></c>
        <c r="H2" s="1" t="inlineStr"><is><t>Files Modified / Created</t></is></c>
        <c r="I2" s="1" t="inlineStr"><is><t>Status</t></is></c>
    </row>';

    // Data rows
    $rowNum = 3;
    foreach ($data as $item) {
        $cellStyle = ($rowNum % 2 === 1) ? '0' : '5';
        $sheetXml .= '<row r="' . $rowNum . '" ht="55" customHeight="1">';
        $sheetXml .= '<c r="A' . $rowNum . '" s="4" t="n"><v>' . $item['s_no'] . '</v></c>';
        $sheetXml .= '<c r="B' . $rowNum . '" s="4" t="inlineStr"><is><t>' . htmlspecialchars($item['date']) . '</t></is></c>';
        $sheetXml .= '<c r="C' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($item['module']) . '</t></is></c>';
        $sheetXml .= '<c r="D' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($item['feature']) . '</t></is></c>';
        $sheetXml .= '<c r="E' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($item['category']) . '</t></is></c>';
        $sheetXml .= '<c r="F' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($item['desc']) . '</t></is></c>';
        $sheetXml .= '<c r="G' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($item['tech']) . '</t></is></c>';
        $sheetXml .= '<c r="H' . $rowNum . '" s="' . $cellStyle . '" t="inlineStr"><is><t>' . htmlspecialchars($item['files']) . '</t></is></c>';
        $sheetXml .= '<c r="I' . $rowNum . '" s="3" t="inlineStr"><is><t>' . htmlspecialchars($item['status']) . '</t></is></c>';
        $sheetXml .= '</row>';
        $rowNum++;
    }

    $sheetXml .= '</sheetData>
    <mergeCells count="1">
        <mergeCell ref="A1:I1"/>
    </mergeCells>
</worksheet>';

    $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
    $zip->close();
}

// 3. Also generate an HTML-based .xls for 100% universal compatibility
$xlsFile = $dir . '/one_month_work_reports_etiop_rapido.xls';
$htmlXls = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style>
    body { font-family: Calibri, sans-serif; font-size: 11pt; }
    table { border-collapse: collapse; width: 100%; }
    .title { background-color: #0F172A; color: #FFFFFF; font-size: 14pt; font-weight: bold; text-align: center; padding: 12px; }
    th { background-color: #1E293B; color: #FFFFFF; font-weight: bold; padding: 8px; border: 1px solid #475569; text-align: left; }
    th.center { text-align: center; }
    td { border: 1px solid #CBD5E1; padding: 8px; vertical-align: top; }
    td.center { text-align: center; }
    td.bold { font-weight: bold; text-align: center; }
    .status-completed { background-color: #DCFCE7; color: #166534; font-weight: bold; text-align: center; }
    .even { background-color: #F8FAFC; }
</style>
</head>
<body>
<table>
    <tr>
        <td colspan="9" class="title">Project: Etiop Rapido - Ride Hailing Operations Dashboard | Date: ' . $todayDate . '</td>
    </tr>
    <tr>
        <th class="center" style="width: 50px;">S.No.</th>
        <th class="center" style="width: 100px;">Date</th>
        <th style="width: 160px;">Module</th>
        <th style="width: 200px;">Feature / Task</th>
        <th style="width: 130px;">Category</th>
        <th style="width: 320px;">Work Description / Details</th>
        <th style="width: 320px;">Key Changes &amp; Technical Implementation</th>
        <th style="width: 250px;">Files Modified / Created</th>
        <th class="center" style="width: 100px;">Status</th>
    </tr>';

foreach ($data as $i => $row) {
    $rowClass = ($i % 2 === 1) ? ' class="even"' : '';
    $htmlXls .= '<tr' . $rowClass . '>
        <td class="bold">' . $row['s_no'] . '</td>
        <td class="bold">' . $row['date'] . '</td>
        <td><strong>' . htmlspecialchars($row['module']) . '</strong></td>
        <td>' . htmlspecialchars($row['feature']) . '</td>
        <td>' . htmlspecialchars($row['category']) . '</td>
        <td>' . htmlspecialchars($row['desc']) . '</td>
        <td>' . htmlspecialchars($row['tech']) . '</td>
        <td><code>' . htmlspecialchars($row['files']) . '</code></td>
        <td class="status-completed">' . htmlspecialchars($row['status']) . '</td>
    </tr>';
}

$htmlXls .= '</table></body></html>';
file_put_contents($xlsFile, $htmlXls);

echo "SUCCESS: ALL 3 FORMATS (.XLSX, .XLS, .CSV) GENERATED MATCHING EXACT SCREENSHOT";

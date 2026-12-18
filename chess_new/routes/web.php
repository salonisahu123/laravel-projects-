<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\RequestRecordingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonthlyClassLogController;
use App\Http\Controllers\CoachAvailabilityController;
use App\Http\Controllers\Admin\SyllabusController;
use App\Http\Controllers\Admin\PgnLibraryController;
use App\Http\Controllers\Admin\CoachScheduleController;

// SECRET ROUTE FOR DEMO TESTING
Route::get('/generate-demo-classes', function () {
    // Ab hum system ke saare assigned batches me 5-5 classes daal denge, taaki koi bhi coach/student ho, sabko class dikhe!
    $allCoachBatches = \Illuminate\Support\Facades\DB::table('coach_batches')->get();
        
    if ($allCoachBatches->isEmpty()) return "ERROR: System me abhi tak koi Batch kisi coach ko assign nahi hai!";

    $createdCount = 0;
    foreach ($allCoachBatches as $batch) {
        for ($i = 1; $i <= 5; $i++) {
            \Illuminate\Support\Facades\DB::table('schedules')->insert([
                'user_id' => \App\Models\Coach::where('id', $batch->coach_id)->value('user_id'),
                'batch_id' => $batch->batch_id,
                'class_id' => 0,
                'class_name' => 'Demo-Cancel-Test-Batch' . $batch->batch_id . '-' . $i,
                'schedule_date' => now()->addDays($i)->format('Y-m-d'),
                'schedule_time' => '11:00:00',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $createdCount++;
        }
    }
    return "SUCCESS: {$createdCount} Classes successfully created for ALL batches in the system!";
});

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
| These routes handle the public-facing pages of the website that anyone 
| can access without logging in.
*/

// Display the landing page/homepage
// Unified Attendance Dashboard
Route::get('/attendance', [\App\Http\Controllers\AttendanceController::class, 'index'])
    ->name('attendance.index')
    ->middleware('auth');

Route::get('/attendance/student-calendar-data', [\App\Http\Controllers\AttendanceController::class, 'studentCalendarData'])
    ->name('attendance.student_calendar_data')
    ->middleware('auth');

Route::get('/recording/play/{id}', [\App\Http\Controllers\RecordingPlaybackController::class, 'play'])
    ->name('recording.play')
    ->middleware('auth');

Route::post('/admin/schedule/{id}/assign-coach', [\App\Http\Controllers\ClassController::class, 'assignCoachToSchedule'])
    ->name('admin.schedule.assign_coach')
    ->middleware('auth');

Route::post('/admin/schedule/{id}/upload-recording', [\App\Http\Controllers\ClassController::class, 'uploadRecording'])
    ->name('admin.schedule.upload_recording')
    ->middleware('auth');

Route::get('/add-cols', function () {
    $cols = [
        'staff_add', 'staff_edit', 'staff_delete', 'staff_view', 'staff_view_all',
        'attendance_add', 'attendance_edit', 'attendance_delete', 'attendance_view', 'attendance_view_all',
        'monthly_class_logs_add', 'monthly_class_logs_edit', 'monthly_class_logs_delete', 'monthly_class_logs_view', 'monthly_class_logs_view_all',
        'auto_recordings_add', 'auto_recordings_edit', 'auto_recordings_delete', 'auto_recordings_view', 'auto_recordings_view_all',
        'syllabus_add', 'syllabus_edit', 'syllabus_delete', 'syllabus_view', 'syllabus_view_all',
        'pgn_library_add', 'pgn_library_edit', 'pgn_library_delete', 'pgn_library_view', 'pgn_library_view_all'
    ];

    foreach($cols as $col) {
        try {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE permissions ADD COLUMN $col TINYINT(1) NOT NULL DEFAULT 0");
        } catch(\Exception $e) {
            // ignore if already exists
        }
    }
    return "Done! Columns added successfully.";
});

Route::get('/', function () {
    return view('frontend.index');
});

// Display the Privacy Policy page
Route::get('/privacy-policy', function () {
    return view('frontend.privacy-policy');
});

// Display the Refund Policy page
Route::get('/Refund-policy', function () {
    return view('frontend.Refund-policy');
});

// Display the Terms and Conditions page
Route::get('/terms-condition', function () {
    return view('frontend.terms-condition');
});

// Display the About Us page
Route::get('/about', function () {
    return view('frontend.about');
});

// Display the Image/Video Gallery page
Route::get('/gallery', function () {
    return view('frontend.gallery');
});

// Display the "Why Choose Us" information page
Route::get('/why-choose', function () {
    return view('frontend.why-choose');
});

// Display the Services page
Route::get('/our-services', function () {
    return view('frontend.our-services');
});

// Display the Contact Us form/page
Route::get('/contact-us', function () {
    return view('frontend.contact-us');
});

// Display the public onboarding application form for a new coach
Route::get('/become-a-coach', function () {
    return view('frontend.become-a-coach');
});

// Handle submission of the public coach onboarding application form
Route::post('/become-a-coach', [CoachController::class, 'store'])->name('coach.store');

// Display the public student registration/enquiry form
Route::get('/students-front-enquiry', function () {
    return view('frontend.student-enquiry');
});


/*
|--------------------------------------------------------------------------
| Staff Management Routes (CRUD)
|--------------------------------------------------------------------------
| Standard resource operations for managing system staff members.
*/

// Set up resource routes (index, create, store, show, edit, update, destroy) for staff
Route::resource('staff', StaffController::class)->middleware('auth');

// Toggle or change the active/inactive status of a specific staff member
Route::post('/staff/{id}/change-status', [StaffController::class, 'changeStatus'])->name('staff.change-status')->middleware('auth');


/*
|--------------------------------------------------------------------------
| Admin Panel & Role-Based Access Control (RBAC) Routes
|--------------------------------------------------------------------------
| Management of user permissions, roles, and administrative dashboards.
*/

// Display the permissions configuration view for a specific user role
Route::get('/roles/{role}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions')->middleware('auth');

// Save updated permission settings assigned to a specific role
Route::post('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update')->middleware('auth');

// List all available user roles inside the system
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index')->middleware('auth');

// Create and store a new user role
Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store')->middleware('auth');

// Update the master details of an existing user role
Route::post('/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update')->middleware('auth');

// Completely remove a user role from the database
Route::delete('/roles/delete/{id}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('auth');

// Render the main administrative control panel dashboard (Requires user authentication)
Route::get('/admin-dashboard', [DashboardController::class, 'adminDashboard'])->middleware('auth')->name('admin.dashboard');

// Resolve attendance alert
Route::post('/admin-dashboard/resolve-alert/{id}', [DashboardController::class, 'resolveAttendanceAlert'])->middleware('auth')->name('admin.resolve_alert');
// Update system coordinator designations from the dashboard (Requires user authentication)
Route::post('/update-coordinator', [DashboardController::class, 'updateCoordinator'])->middleware('auth')->name('update.coordinator');


/*
|--------------------------------------------------------------------------
| Coach Management Routes
|--------------------------------------------------------------------------
| Administrative paths for tracking, modifying, assigning, and viewing coaches.
*/

// Fallback view layer displaying the primary index for managing coaches
Route::get('/coach', function () {
    return view('admin.coach.index');
})->middleware('auth');

// Toggle a coach's record state between online/offline or enabled/disabled
Route::post('/admin/coaches/{id}/toggle-active', [CoachController::class, 'toggleActive'])->name('coach.toggleActive');

// Display a structured index grid of all registered coaches
Route::get('coach', [CoachController::class, 'index'])->name('coach.index')->middleware('auth');

// Render the form to manually onboard/create a new coach via admin panel
Route::get('/coach/create', [CoachController::class, 'create'])->name('coach.create')->middleware('auth');

// Display exhaustive profile details of a single coach to administrators
Route::get('/admin/coaches/{id}/show', [CoachController::class, 'show'])->name('admin.coach.show')->middleware('auth');

// Permanently delete a coach's structural footprint from the database
Route::delete('/admin/coaches/{id}', [CoachController::class, 'destroy'])->name('coach.destroy')->middleware('auth');

// Process status modifications (Approved, Pending, Suspended) for a specific coach
Route::post('/admin/coaches/{id}/status', [CoachController::class, 'updateStatus'])->name('coach.status')->middleware('auth');

// Update fields/properties for a designated coach profile
Route::post('/coach/update/{id}', [CoachController::class, 'update'])->name('coach.update')->middleware('auth');

// Open the administrative editing form interface for a target coach profile
Route::get('/coach/edit/{id}', [CoachController::class, 'edit'])->name('coach.edit')->middleware('auth');

// Allow coaches or admins to view batches currently assigned to a coach
Route::get('/admin/coach/assigned-batch', [CoachController::class, 'showAssignedBatch'])->name('coach.assignedBatch')->middleware('auth');

// Render the logged-in coach's individual user account profile view
Route::get('/admin/coach/profile', [CoachController::class, 'profile'])->name('coach.profile')->middleware('auth');

// PGN Library

Route::get('/admin-pgn-library', [PgnLibraryController::class, 'index'])
    ->name('admin.pgn')
    ->middleware('auth');

Route::post('/admin-pgn-library', [PgnLibraryController::class, 'store'])
    ->name('admin.pgn.store')
    ->middleware('auth');

Route::delete('/admin-pgn-library/{id}', [PgnLibraryController::class, 'destroy'])
    ->name('admin.pgn.destroy')
    ->middleware('auth');

Route::get('/coach-pgn-library', [CoachController::class, 'pgnLibrary'])
    ->name('coach.pgn.library')
    ->middleware('auth');

//admin calendor schedule
Route::get('/admin/coach-schedule', [CoachScheduleController::class, 'index'])
    ->name('admin.coach-schedule')
    ->middleware('auth');

Route::get('/admin/coach-schedule/events', [CoachScheduleController::class, 'events'])
    ->name('admin.coach-schedule.events')
    ->middleware('auth');

//coach syllbus
Route::get('/coach-syllabus', [CoachController::class, 'syllabus'])
    ->name('coach.syllabus')
    ->middleware('auth');

// Admin Test Links
Route::get('/admin-test-links', [\App\Http\Controllers\Admin\TestLinkController::class, 'index'])->name('admin.test-links.index');
Route::post('/admin-test-links', [\App\Http\Controllers\Admin\TestLinkController::class, 'store'])->name('admin.test-links.store');
Route::delete('/admin-test-links/{id}', [\App\Http\Controllers\Admin\TestLinkController::class, 'destroy'])->name('admin.test-links.destroy');

// Admin Study Materials
Route::get('/admin-study-materials', [\App\Http\Controllers\Admin\StudyMaterialController::class, 'index'])->name('admin.study-materials.index');
Route::post('/admin-study-materials', [\App\Http\Controllers\Admin\StudyMaterialController::class, 'store'])->name('admin.study-materials.store');
Route::post('/admin-study-materials/{id}/batches', [\App\Http\Controllers\Admin\StudyMaterialController::class, 'updateBatches'])->name('admin.study-materials.update-batches');
Route::delete('/admin-study-materials/{id}', [\App\Http\Controllers\Admin\StudyMaterialController::class, 'destroy'])->name('admin.study-materials.destroy');


// Coach Test Links
Route::get('/coach-test-links', [CoachController::class, 'testLinks'])
    ->name('coach.test-links')
    ->middleware('auth');
Route::post('/coach-test-links', [\App\Http\Controllers\Admin\TestLinkController::class, 'store'])
    ->name('coach.test-links.store')
    ->middleware('auth');
Route::delete('/coach-test-links/{id}', [\App\Http\Controllers\Admin\TestLinkController::class, 'destroy'])
    ->name('coach.test-links.destroy')
    ->middleware('auth');

// Revoke a student's enrollment mapping from a currently assigned batch
Route::delete('/students/unassign-batch/{id}', [CoachController::class, 'unassignBatch'])->name('students.unassignBatch')->middleware('auth');

// Admin Coach Availability View
Route::get('/admin/all-coach-availability', [CoachAvailabilityController::class, 'adminIndex'])
    ->name('admin.coach.availability')
    ->middleware('auth');

// coach availibility
Route::get('/admin/coach/availability', [CoachAvailabilityController::class, 'index'])
    ->name('coach.availability')
    ->middleware('auth');

Route::post('/admin/coach/availability', [CoachAvailabilityController::class, 'store'])
    ->name('coach.availability.store')
    ->middleware('auth');

Route::put('/admin/coach/availability/{id}', [CoachAvailabilityController::class, 'update'])
    ->name('coach.availability.update')
    ->middleware('auth');

Route::delete('/admin/coach/availability/{id}', [CoachAvailabilityController::class, 'destroy'])
    ->name('coach.availability.destroy')
    ->middleware('auth');

//   

// Fetch data details of a specified coach


// (Route removed, unified into /attendance)
Route::get('/coach/{id}', [CoachController::class, 'show'])->name('coach.show')->middleware('auth');

// Map/assign a student account to an active education batch slot
Route::post('/students/assign-batch', [CoachController::class, 'assignBatchToStudent'])->name('students.assignBatch')->middleware('auth');

// Render the assignment wizard mapping panel for linking students to batches
Route::get('/students/assign-batch', [CoachController::class, 'createAssignedBatch'])->name('students.assignBatchForm')->middleware('auth');

// Look up and track every single student actively sitting inside a definitive coach's batch
Route::get('/admin/coach/{coach}/batch/{batch}/students', [CoachController::class, 'viewBatchStudents'])->name('coach.batch.students')->middleware('auth');

// Store a newly initialized coach profile structure inside storage
Route::post('/coach/store', [CoachController::class, 'storeCoach'])->name('coach.storeCoach')->middleware('auth');

// Monthly Class Logs
Route::get('/admin/monthly-class-logs', [MonthlyClassLogController::class, 'index'])
    ->name('monthly-class-logs.index')
    ->middleware('auth');

// Coach Availability


/*
|--------------------------------------------------------------------------
| Batch Management Routes
|--------------------------------------------------------------------------
| Controls structural group management (batches) for sorting student cohorts.
*/

// Index overview displaying list arrays of operational cohorts/batches
Route::get('batch', [BatchController::class, 'index'])->name('batch.index')->middleware('auth');

// Force trigger automation
Route::post('batch/force-schedule', [BatchController::class, 'forceGenerateClasses'])->name('batch.forceSchedule')->middleware('auth');

// Create and commit a brand new tracking batch to storage
Route::post('/batch', [BatchController::class, 'store'])->name('batch.store')->middleware('auth');

// Provide the data-populated update form layout for an isolated batch
Route::get('/admin/batch/edit/{id}', [BatchController::class, 'edit'])->name('batch.edit')->middleware('auth');

// Process incoming payload updates targeting properties of an active batch
Route::post('/admin/batch/update/{id}', [BatchController::class, 'update'])->name('batch.update')->middleware('auth');

// Delete an unnecessary or legacy batch array entity from database tables
Route::delete('/admin/batch/{id}', [BatchController::class, 'destroy'])->name('batch.destroy')->middleware('auth');


/*
|--------------------------------------------------------------------------
| Class Scheduling & Lecture Management Routes
|--------------------------------------------------------------------------
| Handles planning, modification, historical tracking, and archiving of class sessions.
*/

// Display the index control page listing academic class models
Route::get('class', [ClassController::class, 'index'])->name('class.index')->middleware('auth');

// Commit structural properties for an incoming educational class entry
Route::post('/class', [ClassController::class, 'store'])->name('class.store')->middleware('auth');

// Render the interface editor page for modifying an existing class
Route::get('/admin/class/edit/{id}', [ClassController::class, 'edit'])->name('class.edit')->middleware('auth');

// Apply updated form modifications onto a registered structural class entry
Route::post('/admin/class/update/{id}', [ClassController::class, 'update'])->name('class.update')->middleware('auth');

// Purge an existing baseline class model out of the live database
Route::delete('/admin/class/{id}', [ClassController::class, 'destroy'])->name('class.destroy')->middleware('auth');

// Fetch history lists containing past classes successfully run by a logged-in coach
Route::get('/admin/coach/complete-class', [ClassController::class, 'showCompletedClass'])->name('coach.completeClass')->middleware('auth');

// Modify the ongoing status flags of a unique scheduled class (e.g., Cancelled, Delayed)
Route::post('/schedule-class/{id}/status', [ClassController::class, 'updateStatus'])->name('schedule.updateStatus')->middleware('auth');

// Render administrative or coach planning dashboards tracking planned sessions
Route::get('/schedule-class', [ClassController::class, 'indexScheduleClass'])->name('coach.scheduleClass')->middleware('auth');

//cancel a scheduled class
Route::post(
    '/schedule-class/{id}/cancel',
    [ClassController::class, 'cancelClass']
)
    ->name('schedule.cancel')
    ->middleware('auth');

// cancelled classes for coach
Route::get('/admin/coach/cancelled-class', [ClassController::class, 'cancelledClasses'])
    ->name('coach.cancelled.classes')
    ->middleware('auth');

//student cancelled classes
Route::get(
    '/student/cancelled-class',
    [StudentController::class, 'cancelledClasses']
)->name('student.cancelled.class');


// Save a newly organized agenda schedule event mapping out a class session
Route::post('/schedule-class/store', [ClassController::class, 'storeScheduleClass'])->name('schedule.store')->middleware('auth');
Route::get('/admin/batch/{id}/next-manual-class-info', [ClassController::class, 'getNextManualClassInfo'])->name('admin.batch.next_manual_class')->middleware('auth');
Route::post('/admin/schedule-class/manual-store', [ClassController::class, 'storeManualScheduleClass'])->name('admin.schedule.manual_store')->middleware('auth');

// Render the live session interface for a scheduled class (e.g., Zoom, Google Meet)
Route::get('/coach/classroom/{id}', [ClassController::class, 'classroom'])->name('coach.classroom')->middleware('auth');
Route::post('/coach/classroom/{id}/assign-homework', [ClassController::class, 'assignHomework'])->name('coach.assign_homework')->middleware('auth');


Route::get('/schedule/start/{id}', [ClassController::class, 'startClass'])
    ->name('schedule.start')
    ->middleware('auth');
Route::get('/schedule/launch/{id}', [ClassController::class, 'launchClassSigned'])
    ->name('schedule.launch')
    ->middleware('signed');
Route::post('/coach/classroom/{id}/end-class', [ClassController::class, 'endClass'])
    ->name('coach.end_class')
    ->middleware('auth');

// Open data management fields allowing changes to an upcoming scheduled session
Route::get('/admin/schedule-class/edit/{id}', [ClassController::class, 'editScheduleClass'])->name('schedule.edit')->middleware('auth');

// Push structural updates detailing modifications onto a targeted class agenda schedule
Route::post('/admin/schedule-class/update/{id}', [ClassController::class, 'updateScheduleClass'])->name('schedule.update')->middleware('auth');

// Delete a mapped out, unneeded upcoming class scheduling agenda item
Route::delete('/schedule-class/{id}', [ClassController::class, 'destroyScheduleClass'])->name('schedule.destroy')->middleware('auth');

// Generate or Re-generate Zoom Meeting Link for a scheduled class
Route::post('/admin/schedule-class/{id}/regenerate-zoom', [ClassController::class, 'regenerateZoomMeeting'])->name('admin.schedule.regenerate_zoom')->middleware('auth');

// Admin Manually Complete Class with Recording Upload or Zoom Link
Route::post('/admin/schedule-class/{id}/complete', [ClassController::class, 'adminCompleteScheduleClass'])->name('admin.schedule.complete')->middleware('auth');

// Export Schedule Classes to Excel / CSV
Route::get('/admin/schedule-class/export-excel', [ClassController::class, 'exportScheduleClassesExcel'])->name('admin.schedule.export_excel')->middleware('auth');

// Allow administrators to monitor global historical records of all archived completed classes
Route::get('/admin/completed-classes', [ClassController::class, 'showAllCompletedClassForAdmin'])->name('admin.completed.classes')->middleware('auth');

// New Routes for Attendance and Recordings
Route::get('/admin/auto-recordings', [ClassController::class, 'adminAutoRecordings'])->name('admin.auto.recordings')->middleware('auth');
Route::get('/admin/zoom/sync-recordings', [ClassController::class, 'syncZoomRecordingsWeb'])->name('admin.zoom.sync_recordings')->middleware('auth');

// (Route removed, unified into /attendance)

// Remove historical data records detailing an archived, completed class entity
Route::delete('/admin/completed-class/{id}', [ClassController::class, 'deleteCompletedClass'])->name('admin.completed.class.delete')->middleware('auth');


/*
|--------------------------------------------------------------------------
| Fee & Financial Tracking Routes
|--------------------------------------------------------------------------
| Paths managing invoicing processing, tracking records, and receipt processing.
*/

// Allow a student user to open their personal statement tracking history and invoices
Route::get('/student-fees-view', [FeeController::class, 'studentView'])->name('fees.studentView')->middleware('auth');

// Master overview panel mapping invoices and tracking collections for admins
Route::get('/fees', [FeeController::class, 'index'])->name('fees.index')->middleware('auth');
Route::post('/fees/run-automation', [FeeController::class, 'runAutomationNow'])->name('fees.runAutomation')->middleware('auth');
Route::post('/fees/{id}/quick-payment', [FeeController::class, 'quickPaymentUpdate'])->name('fees.quickPayment')->middleware('auth');
Route::post('/fees/{id}/update-billing-cycle', [FeeController::class, 'updateBillingCycle'])->name('fees.updateBillingCycle')->middleware('auth');
Route::get('/fees/export-excel', [FeeController::class, 'exportExcel'])->name('fees.exportExcel')->middleware('auth');
Route::get('/fees/{id}/export-excel', [FeeController::class, 'exportSingleExcel'])->name('fees.exportSingleExcel')->middleware('auth');
Route::get('/fees/{id}/history', [FeeController::class, 'historyJson'])->name('fees.history')->middleware('auth');

// Render the invoice preparation view to log incoming student fee bills
Route::get('/fees/create', [FeeController::class, 'create'])->name('fees.create')->middleware('auth');

// Save transactional collection configurations logged into fee billing records
Route::post('/fees/store', [FeeController::class, 'store'])->name('fees.store')->middleware('auth');

// Render the adjustment panel modifying an existing structural invoice statement
Route::get('/fees/{id}/edit', [FeeController::class, 'edit'])->name('fees.edit')->middleware('auth');

// Apply updated parameter collections over a recorded transactional invoice statement
Route::post('/fees/{id}/update', [FeeController::class, 'update'])->name('fees.update')->middleware('auth');

// Erase transactional record listings regarding an individual tracking invoice item
Route::get('/fees/{id}/delete', [FeeController::class, 'destroy'])->name('fees.destroy')->middleware('auth');

// Read information details associated with an individual invoice statement
Route::get('/fees/{id}', [FeeController::class, 'show'])->name('fees.show')->middleware('auth');


/*
|--------------------------------------------------------------------------
| Student Profiles & Academic Activity Routes
|--------------------------------------------------------------------------
| Core paths handles profiles, histories, homework assignments, and scheduling details.
*/

// Index overview capturing global directory arrays of registered student profiles
Route::get('/students', [StudentController::class, 'index'])->name('students.index')->middleware('auth');

// Render input form modules to manually spin up/register student profiles
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create')->middleware('auth');

// Fetch old batch recordings for student assignment
Route::get('/admin/batch/{id}/recordings', [StudentController::class, 'getBatchRecordings'])->name('admin.batch.recordings')->middleware('auth');

// Save a student profile entry entity directly onto system server storage
Route::post('/students', [StudentController::class, 'store'])->name('students.store')->middleware('auth');

// Access editing screens to modify data attached to an individual student file
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit')->middleware('auth');

// Put incoming modifications on user configurations for a designated student account
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update')->middleware('auth');

// Detailed breakdown panel tracking progress specifics for a chosen student
Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show')->middleware('auth');

// Remove an active student framework entity cleanly out of system data storage
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy')->middleware('auth');

// Toggle standard lifecycle states (e.g., Active, Suspended, Graduated) of a student
Route::post('/students/{id}/status', [StudentController::class, 'updateStatus'])->name('students.updateStatus')->middleware('auth');

// Review track lines containing complete behavioral or payment history lines of a student
Route::get('/students/{id}/history', [StudentController::class, 'history'])->name('students.history')->middleware('auth');

// Render the contextual target dashboard profile tracking details of the current student
Route::get('/admin/student/profile', [StudentController::class, 'profile'])->name('student.profile')->middleware('auth');

// Open the task module list for a logged-in student tracking homework assignments
Route::get('/student-assignments', [StudentController::class, 'studentAssignment'])->name('studentAssignment')->middleware('auth');

// Let administration manage, evaluate, and track worldwide learning task assignments
Route::get('/admin-assignments', [StudentController::class, 'adminAssignment'])->name('adminAssignment')->middleware('auth');

// Save a newly compiled academic assignment profile to push out onto students
Route::post('/assignments/store', [StudentController::class, 'storeAssignment'])->name('assignment.store')->middleware('auth');

// Unlink and permanently purge an old homework assignment model out of existence
Route::delete('/assignments/{id}', [StudentController::class, 'destroyAssignment'])->name('assignment.destroy')->middleware('auth');

// Admin Syllabus
Route::get('/admin-syllabus', [SyllabusController::class, 'index'])
    ->name('syllabus.index')
    ->middleware('auth');

Route::post('/admin-syllabus/store', [SyllabusController::class, 'store'])
    ->name('syllabus.store')
    ->middleware('auth');

Route::delete('/admin-syllabus/{id}', [SyllabusController::class, 'destroy'])
    ->name('syllabus.destroy')
    ->middleware('auth');

// Student Study Material (Topics with Locks)
Route::get('/student-study-material', [StudentController::class, 'studentStudyMaterial'])
    ->name('student.study-material')
    ->middleware('auth');


// Render calendar matrix lines mapping out upcoming live classes for logged-in students
Route::get('/student-schedule-class', [StudentController::class, 'indexScheduleClass'])->name('student.scheduleClass')->middleware('auth');

// Fetch calendar events JSON for Student Calendar
Route::get('/student-calendar-events', [StudentController::class, 'getCalendarEvents'])->name('student.calendarEvents')->middleware('auth');

// Student Test Links - BLOCKED (coach only feature)
Route::get('/student-test-links', function() {
    // Redirect students away - test links are for coaches only
    return redirect('/student-dashboard')->with('error', 'Test Links are only available for coaches.');
})->name('student.test-links')->middleware('auth');

Route::get(
    '/student-schedule/{id}/status',
    [StudentController::class, 'scheduleStatus']
)->name('student.schedule.status')
    ->middleware('auth');
Route::get(
    '/student-schedule/{id}/join',
    [StudentController::class, 'joinClass']
)->name('student.schedule.join')
    ->middleware('auth');
//cancel a scheduled class by student
Route::post(
    '/student-schedule/{id}/cancel',
    [StudentController::class, 'cancelClass']
)
    ->name('student.schedule.cancel');


// Display historical archive rosters containing all courses a student has finished attending
Route::get('/student-complete-class', [StudentController::class, 'completeScheduleClass'])->name('student.completeClass')->middleware('auth');

Route::get(
    '/schedule/{id}/attendance',
    [CoachController::class, 'attendance']
)->name('schedule.attendance')->middleware('auth');

Route::post(
    '/schedule/{id}/attendance',
    [CoachController::class, 'saveAttendance']
)->name('schedule.saveAttendance')->middleware('auth');

Route::get('/zoom/test/{meetingId}', function ($meetingId) {

    $zoom = app(\App\Services\ZoomService::class);

    return response()->json(
        $zoom->getMeetingParticipants($meetingId)
    );
});
// (Route removed, unified into /attendance)
/*
|--------------------------------------------------------------------------
| Lecture Recordings & Media Requests Routes (Removed from Student/Coach/Admin)
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| CRM Enquiries & Customer Feedback Ingestion Routes
|--------------------------------------------------------------------------
| Monitors background pipeline data elements incoming via information desks.
*/

// Admin data desk viewing pipelines filled out by frontend lead forms
Route::get('/admin-back-enquiry', [StudentController::class, 'indexStudentEnquiryAdmin'])->name('admin-back-enquiry.index')->middleware('auth');

// Save structural enquiry form components forwarded by frontend lead generation links
Route::post('/students-enquiry', [StudentController::class, 'storeStudentEnquiry'])->name('students.storeStudentEnquiry');

// Purge an old CRM lead submission item out of visibility index streams
Route::delete('/students-enquiry/{id}', [StudentController::class, 'destroyStudentEnquiry'])->name('studentsEnquiry.destroy')->middleware('auth');

// Display aggregated view lists summarizing plain directory messages filed over contact points
Route::get('/show-contact-list', function () {
    return view('admin.contact-list');
})->middleware('auth');


/*
|--------------------------------------------------------------------------
| Authentication & Profile Setting Operations
|--------------------------------------------------------------------------
| Standard operations securing system access points and enabling credential maintenance.
*/

// Display the administrative profile settings panel for the logged-in admin user
Route::get('/admin-profile', function () {
    return view('admin.user-profile');
})->middleware('auth');

// Render the secure interface form module required to perform password alterations
Route::get('/admin/change-password', [AuthController::class, 'showChangePasswordForm'])->name('showChangePasswordForm.show')->middleware('auth');

// Process incoming secure request data validating adjustments to user access passwords
Route::post('/admin/change-password', [AuthController::class, 'updatePassword'])->name('password.update')->middleware('auth');

// Present the core entry layout prompt allowing users to provide login credentials
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Process verification inputs matching credential pairs to initialize login sessions
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Safely clear system session structures and log out the user account
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//zoom 
Route::get('/zoom/token', function () {
    return app(\App\Services\ZoomService::class)->generateAccessToken();
});

Route::get('/run-scheduler', function () {
    \Illuminate\Support\Facades\Artisan::call('classes:generate');
    return "Scheduler Run Successfully! Generated output: " . \Illuminate\Support\Facades\Artisan::output();
});
Route::get('/test-zoom-email', function () {
    $email = config('services.zoom.host_email');
    $zoom = new \App\Services\ZoomService();
    try {
        $meeting = $zoom->createMeeting([
            'topic' => 'Test Email',
            'start_time' => now()->addMinutes(10)->format('Y-m-d\TH:i:s'),
            'duration' => 30,
            'agenda' => 'Testing email API',
        ]);
        return 'SUCCESS! Configured Email: ' . $email . ' | Meeting ID: ' . $meeting['id'];
    } catch (\Exception $e) {
        return 'ZOOM API ERROR for email (' . $email . '): ' . $e->getMessage();
    }
});

Route::get('/refresh-zoom-tokens', function () {
    $schedules = \App\Models\Schedule::where('schedule_date', date('Y-m-d'))->get();
    $count = 0;
    foreach($schedules as $schedule) {
        try {
            $zoom = new \App\Services\ZoomService();
            $meeting = $zoom->createMeeting([
                'topic' => 'Fresh Demo Token',
                'start_time' => now()->format('Y-m-d\TH:i:s'),
                'duration' => 60
            ]);
            $schedule->update([
                'zoom_meeting_id' => $meeting['id'],
                'zoom_join_url' => $meeting['join_url'],
                'zoom_start_url' => $meeting['start_url']
            ]);
            $count++;
        } catch (\Exception $e) {}
    }
    return "SUCCESS: Refreshed Zoom tokens for " . $count . " classes today. You can now test START CLASS button!";
});

Route::get('/reset-cancellations', function () {
    $count = \App\Models\Schedule::where('status', 'cancelled_by_coach')
        ->update([
            'status' => 'pending',
            'cancelled_by_user_id' => null,
            'cancelled_by_user_type' => null
        ]);
    return "SUCCESS: Restored " . $count . " cancelled classes back to pending. Your cancel limit is reset to 0!";
});


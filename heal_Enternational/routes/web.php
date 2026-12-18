<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\PortalCredentialController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CompletionReportController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

Route::get('/download-complete-report', function () {
    $file = public_path('reports/Heal_International_Complete_Work_Report.xlsx');
    if (!file_exists($file)) {
        abort(404, 'Report file not found.');
    }
    return response()->download($file, 'Heal_International_Complete_Work_Report.xlsx', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ]);
});

Route::get('/download-heal-report', function () {
    $file = public_path('reports/Heal_International_Work_Report_November_2026.xlsx');
    if (!file_exists($file)) {
        abort(404, 'Report file not found.');
    }
    return response()->download($file, 'Heal_International_Work_Report_November_2026.xlsx', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ]);
});

Route::get('/download-work-report', function () {
    $file = public_path('reports/November_2026_Complete_Work_Report.xlsx');
    if (!file_exists($file)) {
        abort(404, 'Report file not found.');
    }
    return response()->download($file, 'November_2026_Complete_Work_Report.xlsx', [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ]);
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES - GUEST ONLY
|--------------------------------------------------------------------------
| Accessible only when user is NOT logged in.
|--------------------------------------------------------------------------
*/

Route::middleware(['guest'])->group(function () {

    Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }

    return app(\App\Http\Controllers\Admin\AuthController::class)->login();
  })->name('login');

    Route::prefix('admin')->name('admin.')->group(function () {

        // Login
        Route::post('/login-check', [AuthController::class, 'loginCheck'])->name('login.check');

        // OTP
        Route::get('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
        Route::post('/verify-otp-check', [AuthController::class, 'verifyOtpCheck'])->name('verify.otp.check');

        // Forgot Password
        
        // Step 1: Enter email and generate OTP
        Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
            ->name('forgot.password');
        
        Route::post('/forgot-password-check', [AuthController::class, 'forgotPasswordCheck'])
            ->name('forgot.password.check');
        
        // Step 2: OTP verification page
        Route::get('/forgot-password/verify-otp', [AuthController::class, 'forgotPasswordVerifyOtp'])
            ->name('forgot.password.verify.otp');
        
        Route::post('/forgot-password/verify-otp', [AuthController::class, 'forgotPasswordVerifyOtpCheck'])
            ->name('forgot.password.verify.otp.check');
        
        // Step 3: Reset password page
        Route::get('/reset-password', [AuthController::class, 'resetPassword'])
            ->name('reset.password');
        
        Route::post('/reset-password', [AuthController::class, 'resetPasswordCheck'])
            ->name('reset.password.check');
            });

});

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES - AUTH MIDDLEWARE
|--------------------------------------------------------------------------
| All routes below require logged-in admin/user.
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD & PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifications/{id}/read', [DashboardController::class, 'markAsRead'])->name('notifications.read');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile-update', [AuthController::class, 'profileUpdate'])->name('profile.update');

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | STAFF MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff/store', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{id}/show', [StaffController::class, 'show'])->name('staff.show');
    Route::get('/staff/{id}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/update/{id}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/delete/{id}', [StaffController::class, 'destroy'])->name('staff.delete');
    Route::post('/staff/{id}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggleStatus');

    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */

    Route::get('/roles/create', [RoleController::class, 'index'])->name('roles.create');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles/store', [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::get('/roles/delete/{id}', [RoleController::class, 'delete'])->name('roles.delete');

    /*
    |--------------------------------------------------------------------------
    | PERMISSIONS
    |--------------------------------------------------------------------------
    */

    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('/permissions/{id}/show', [PermissionController::class, 'show'])->name('permissions.show');
    Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('/permissions/update/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permissions/delete/{id}', [PermissionController::class, 'delete'])->name('permissions.delete');

    /*
    |--------------------------------------------------------------------------
    | CLIENTS
    |--------------------------------------------------------------------------
    */

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{id}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{id}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{id}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::post('/clients/{id}/toggle-status', [ClientController::class, 'toggleStatus'])->name('clients.toggleStatus');

    /*
    |--------------------------------------------------------------------------
    | PROJECTS
    |--------------------------------------------------------------------------
    */

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}/show', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/update/{id}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/delete/{id}', [ProjectController::class, 'destroy'])->name('projects.delete');
    Route::patch('/projects/{id}/status', [ProjectController::class, 'updateStatus'])->name('projects.status');

    Route::post('/projects/change-stage-modal', [ProjectController::class, 'changeStageModal'])->name('projects.changeStageModal');

    Route::get('/projects/{id}/message', [ProjectController::class, 'projectMessage'])->name('projects.message');
    Route::post('/projects/{id}/send-message', [ProjectController::class, 'sendMessage'])->name('projects.sendMessage');
    Route::post('/projects/{projectId}/generate-report', [CompletionReportController::class, 'generate'])->name('projects.generateReport');
    Route::get('/get-client-companies/{clientId}', [ProjectController::class, 'getClientCompanies'])->name('projects.getClientCompanies');

    Route::post('/projects/{id}/reassign-staff', [ProjectController::class, 'reassignStaff'])->name('projects.reassignStaff');

    Route::post('/projects/{id}/forms/generate', [ProjectController::class, 'generateForm'])->name('projects.forms.generate');
    Route::get('/projects/forms/{id}/view', [ProjectController::class, 'viewForm'])->name('projects.forms.view');
    Route::get('/projects/forms/{id}/edit', [ProjectController::class, 'editForm'])->name('projects.forms.edit');
    Route::post('/projects/forms/{id}/update', [ProjectController::class, 'updateForm'])->name('projects.forms.update');
    Route::get('/projects/forms/{id}/pdf', [ProjectController::class, 'generateFormPdf'])->name('projects.forms.pdf');

    ////////////////////// QUERIES /////////////////////////////////////////////////////////

    Route::post('/projects/{id}/queries/store', [ProjectController::class, 'storeQuery'])
    ->name('projects.queries.store');

    Route::get('/queries/{id}', [ProjectController::class, 'viewQuery'])
        ->name('projects.queries.view');

    Route::post('/queries/{id}/staff-remarks', [ProjectController::class, 'saveQueryStaffRemarks'])
        ->name('projects.queries.staffRemarks');

    Route::post('/queries/{id}/response', [ProjectController::class, 'submitQueryResponse'])
        ->name('projects.queries.response');

    Route::post('/projects/stage-update-modal', [ProjectController::class, 'saveStageUpdate'])->name('projects.saveStageUpdate');
    
    Route::post('/projects/{project}/reopen', [ProjectController::class, 'reopenProject'])
    ->name('projects.reopen');
    
    Route::post('/projects/{id}/change-status', [ProjectController::class, 'changeStatus'])
    ->name('projects.change-status');

    Route::post('/projects/{id}/sync-portal-status',[ProjectController::class, 'syncPortalStatus'])
    ->name('projects.sync-portal-status');
    
    Route::post('/projects/{id}/manual-portal-status',[ProjectController::class, 'updateManualPortalStatus'])
    ->name('projects.manual-portal-status');

    /*
    |--------------------------------------------------------------------------
    | PORTAL CREDENTIALS
    |--------------------------------------------------------------------------
    */

    Route::post('/projects/{project}/credentials', [PortalCredentialController::class, 'store'])->name('projects.credentials.store');
    Route::put('/credentials/{id}', [PortalCredentialController::class, 'update'])->name('projects.credentials.update');
    Route::post('/credentials/{id}/reveal', [PortalCredentialController::class, 'reveal'])->name('projects.credentials.reveal');
    Route::delete('/credentials/{credential}', [PortalCredentialController::class, 'destroy'])->name('projects.credentials.delete');

    /*
    |--------------------------------------------------------------------------
    | PROJECT MESSAGES
    |--------------------------------------------------------------------------
    */

    Route::post('/projects/messages/store', [MessageController::class, 'store'])->name('projects.messages.store');
    
    /*
    |--------------------------------------------------------------------------
    | COMPLETION REPORTS
    |--------------------------------------------------------------------------
    */
    
    Route::get('/completion-reports', [CompletionReportController::class, 'index'])
        ->name('completion-reports.index');
    
    Route::get('/completion-reports/{id}', [CompletionReportController::class, 'show'])
        ->name('completion-reports.show');
    
    Route::get('/completion-reports/{id}/print', [CompletionReportController::class, 'printReport'])
    ->name('completion-reports.print');
  

    /*
    |--------------------------------------------------------------------------
    | DOCUMENT MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');

    Route::get('/projects/{projectId}/documents', [DocumentController::class, 'index'])->name('documents.project');

    Route::post('/documents/{id}/verify', [DocumentController::class, 'verify'])->name('documents.verify');
    Route::post('/documents/{id}/reject', [DocumentController::class, 'reject'])->name('documents.reject');
    Route::post('/documents/{id}/reupload', [DocumentController::class, 'reupload'])->name('documents.reupload');
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])->name('documents.delete');

    Route::get('/documents/upload-on-behalf', [DocumentController::class, 'uploadOnBehalfPage'])->name('documents.project.page');
    Route::post('/documents/upload-on-behalf', [DocumentController::class, 'uploadOnBehalfStore'])->name('documents.project.store');

    Route::get('/documents/project-documents/{project}', [DocumentController::class, 'getProjectDocuments'])->name('documents.project.documents');

    Route::get('/clients/{clientId}/documents', [DocumentController::class, 'clientDocuments'])->name('clients.documents');

    Route::get('/documents/{id}/history', [DocumentController::class, 'versionHistory'])->name('documents.history');
    
    /*
    |--------------------------------------------------------------------------
    | AUDIT LOGS
    |--------------------------------------------------------------------------
    */

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
    ->name('audit-logs.index');

    /*
    |--------------------------------------------------------------------------
    | TASK MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks/store', [TaskController::class, 'store'])->name('tasks.store');

    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}/update', [TaskController::class, 'update'])->name('tasks.update');

    Route::get('/tasks/{id}/show', [TaskController::class, 'show'])->name('tasks.show');

    Route::post('/tasks/{id}/change-status', [TaskController::class, 'changeStatus'])->name('tasks.changeStatus');

    Route::delete('/tasks/{id}/delete', [TaskController::class, 'destroy'])->name('tasks.delete');

    Route::get('/my-tasks', [TaskController::class, 'myTasks'])->name('tasks.my');
    Route::get('/completed-tasks', [TaskController::class, 'completed'])->name('tasks.completed');
});


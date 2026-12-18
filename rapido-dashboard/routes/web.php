<?php

use App\Http\Controllers\Api\Driver\DriverWalletController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParcelController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', function () {
    $stats = ['drivers' => 0, 'orders' => 0];

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('drivers')) {
            $stats['drivers'] = \App\Models\Driver::count();
        }
        $ridesCount = \Illuminate\Support\Facades\Schema::hasTable('rides') ? \App\Models\Ride::count() : 0;
        $parcelsCount = \Illuminate\Support\Facades\Schema::hasTable('parcels') ? \App\Models\Parcel::count() : 0;
        $stats['orders'] = $ridesCount + $parcelsCount;
    } catch (\Throwable $e) {
        // Fallback to zero counts if DB is not yet migrated
    }

    return view('welcome', compact('stats'));
})->name('home');

// Public Landing Contact / Partnership Inquiry
Route::post('/contact-inquiry', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'contact' => ['required', 'string', 'max:120'],
        'topic' => ['required', 'string', 'max:80'],
        'message' => ['required', 'string', 'max:1000'],
    ]);

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('app_notifications')) {
            \App\Models\AppNotification::notify(
                title: "Contact Inquiry ({$validated['topic']})",
                message: "{$validated['name']} ({$validated['contact']}): {$validated['message']}",
                type: 'user',
                link: route('notifications.index')
            );
        }
    } catch (\Throwable $e) {
        // Keep inquiry response smooth even if notifications table is unavailable
    }

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Thank you! Our support team will contact you shortly.',
        ]);
    }

    return back()->with('success', 'Thank you! Your inquiry has been sent to our support team.');
})->middleware('throttle:10,1')->name('landing.contact');

// Direct API Documentation Downloads for Flutter Developers (Forces instant file download in browser)
Route::get('/download/user-apis', fn () => response()->download(public_path('ETIOP_USER_APIS.md'), 'ETIOP_USER_APIS.md', ['Content-Type' => 'text/markdown']));
Route::get('/download/parcel-apis', fn () => response()->download(public_path('ETIOP_PARCEL_FLOW_APIS_UPDATE.md'), 'ETIOP_PARCEL_FLOW_APIS_UPDATE.md', ['Content-Type' => 'text/markdown']));
Route::get('/download/flutter-update', fn () => response()->download(public_path('ETIOP_FLUTTER_API_UPDATES_04DEC.md'), 'ETIOP_FLUTTER_API_UPDATES_04DEC.md', ['Content-Type' => 'text/markdown']));
Route::get('/download/driver-apis', fn () => response()->download(public_path('ETIOP_DRIVER_APIS.md'), 'ETIOP_DRIVER_APIS.md', ['Content-Type' => 'text/markdown']));
Route::get('/download/apis-zip', fn () => response()->download(public_path('Etiop_Flutter_APIs_Documentation.zip'), 'Etiop_Flutter_APIs_Documentation.zip'));

// Fallback Storage File Server (Prevents 403/404 when shared-hosting /storage symlink is blocked or missing)
Route::get('/storage/{path}', function (string $path) {
    $normalized = ltrim(str_replace(['\\', "\0"], ['/', ''], $path), '/');
    if ($normalized === '' || str_contains($normalized, '..')) {
        abort(404);
    }

    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalized)) {
        return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path($normalized));
    }

    abort(404);
})->where('path', '.*')->name('storage.fallback');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile & Password Management
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::put('/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    // Comprehensive Reports Download (Excel & CSV)
    Route::get('/reports/download/excel', [ReportController::class, 'downloadExcel'])->name('reports.excel');
    Route::get('/reports/download/csv', [ReportController::class, 'downloadCsv'])->name('reports.csv');

    // Notifications Center (Real-Time Bell, AJAX Read/Unread, Push Broadcast, Info Modal)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/list', [NotificationController::class, 'index'])->name('notifications.list');
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->whereNumber('id')->name('notifications.show');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->whereNumber('id')->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->whereNumber('id')->name('notifications.destroy');
    Route::post('/notifications/broadcast', [NotificationController::class, 'broadcast'])->name('notifications.broadcast');

    // Deep-link fallbacks to prevent 404 on mobile simulation URLs
    Route::redirect('/driver/scheduled', '/rides');
    Route::redirect('/driver/trips/{id?}', '/rides');

    // User Module (CRUD + status toggle + CSV Export)
    Route::get('/users/export/csv', [UserController::class, 'exportCsv'])->name('users.export');
    Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::resource('users', UserController::class);

    // Driver Module (CRUD + status toggle + Verification + CSV Export)
    Route::get('/kyc-approvals', [DriverController::class, 'kycApprovals'])->name('drivers.kyc-approvals');
    Route::get('/drivers/{driver}/document/{type}', [DriverController::class, 'viewDocument'])->name('drivers.document');
    Route::get('/drivers/{driver}/statement', [DriverWalletController::class, 'adminPrintStatement'])->name('drivers.statement');
    Route::get('/drivers/export/csv', [DriverController::class, 'exportCsv'])->name('drivers.export');
    Route::patch('/drivers/{driver}/status', [DriverController::class, 'toggleStatus'])->name('drivers.toggle-status');
    Route::patch('/drivers/{driver}/verification', [DriverController::class, 'updateVerification'])->name('drivers.update-verification');
    Route::resource('drivers', DriverController::class);

    // Driver Bank Account KYC Module (P2 Phase 1)
    Route::get('/bank-accounts/kyc', [\App\Http\Controllers\Admin\AdminBankAccountController::class, 'index'])->name('admin.bank-accounts.index');
    Route::get('/bank-accounts/kyc/{bankAccount}', [\App\Http\Controllers\Admin\AdminBankAccountController::class, 'show'])->name('admin.bank-accounts.show');
    Route::patch('/bank-accounts/kyc/{bankAccount}/approve', [\App\Http\Controllers\Admin\AdminBankAccountController::class, 'approve'])->name('admin.bank-accounts.approve');
    Route::patch('/bank-accounts/kyc/{bankAccount}/reject', [\App\Http\Controllers\Admin\AdminBankAccountController::class, 'reject'])->name('admin.bank-accounts.reject');

    // Ride Bookings Module (CRUD + status update + CSV Export)
    Route::get('/rides/export/csv', [RideController::class, 'exportCsv'])->name('rides.export');
    Route::patch('/rides/{ride}/status', [RideController::class, 'updateStatus'])->name('rides.update-status');
    Route::resource('rides', RideController::class);

    // Parcel Deliveries Module (CRUD + status update + CSV Export)
    Route::get('/parcels/export/csv', [ParcelController::class, 'exportCsv'])->name('parcels.export');
    Route::patch('/parcels/{parcel}/status', [ParcelController::class, 'updateStatus'])->name('parcels.update-status');
    Route::resource('parcels', ParcelController::class);
});

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BackendController\UserController;
use App\Http\Controllers\BackendController\StaffController;
use App\Http\Controllers\BackendController\RoleController;
use App\Http\Controllers\BackendController\BannerController;
use App\Http\Controllers\BackendController\RolePermissionController;
use App\Http\Controllers\BackendController\CategoryController;
use App\Http\Controllers\BackendController\ShopController;
use App\Http\Controllers\BackendController\RequirementController;
use App\Http\Controllers\BackendController\SubcategoryController;
use App\Http\Controllers\BackendController\SupportController;
use App\Http\Controllers\ErrorPageController;
use App\Http\Controllers\BackendController\LocationBannerController;
use App\Http\Controllers\Auth\ForgotPasswordApiController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/playstore', function () {
    $playstore = DB::table('playstores')->first();

    return response()->json([
        'playstore_url' => $playstore?->playstore_url
    ]);
});

Route::get('/admin/payment-receipt/{id}', [StaffController::class, 'paymentReceipt'])
    ->name('admin.payment.receipt');
Route::get('/check-path', function () {
    return [
        'base_path'    => base_path(),
        'artisan_path' => base_path('artisan'),
        'php_version'  => phpversion(),
        'laravel_version' => app()->version(),
    ];
});


 Route::resource('location-banner', LocationBannerController::class); 
Route::get('/', function () {
    return view('website'); // Replace with your actual Blade file name (without .blade.php)
});

Route::get('/contact-us', function () {
    return view('contact'); // Replace with your actual Blade file name (without .blade.php)
});

Route::get('/privacy-policy', function () {
    return view('privacy'); // Replace with your actual Blade file name (without .blade.php)
});
Route::get('/terms-condition', function () {
    return view('terms'); // Replace with your actual Blade file name (without .blade.php)
});

Route::post('/submit-enquiry', [SupportController::class, 'frontEnquiryStore'])->name('submit.enquiry');

Route::get('error-404', [ErrorPageController::class, 'index404'])->name('error-404');
Route::get('error-500', [ErrorPageController::class, 'index500'])->name('error-500');
Auth::routes();
//Language Translation


Route::get('get-enquiry', [SupportController::class, 'indexenquiry'])->name('get-enquiry');

Route::delete('destroy-enquiry/{id}', [SupportController::class, 'destroy'])->name('enquiry.destroy');

Route::get('reset-password-form/{token}', [ForgotPasswordApiController::class, 'ResetPasswordForm']);
Route::post('password-update', [ForgotPasswordApiController::class, 'updatePassword']);

Route::get('index/{locale}', [App\Http\Controllers\HomeController::class, 'lang'])->middleware('auth');

Route::get('/loginpage', [App\Http\Controllers\HomeController::class, 'root'])->name('root')->middleware('auth');



Route::resource('subcategories', SubcategoryController::class)->middleware('auth');


Route::get('/payment-view', function () {
    return view('backend.payment.view-payment'); // Replace with your actual Blade file name (without .blade.php)
});
Route::delete('/shopotherimages/{id}', [ShopController::class, 'deleteOtherImage'])->middleware('auth');
Route::patch('/shop/{shop}/status', [ShopController::class, 'changeStatus'])->name('shop.changeStatus')->middleware('auth');
Route::patch('/shop/{id}/priority', [ShopController::class, 'updatePriority'])->name('shop.priority');

Route::resource('userall', UserController::class)->middleware('auth');
Route::resource('staff', StaffController::class)->middleware('auth');
Route::resource('roles', RoleController::class)->middleware('auth');
Route::resource('categories', CategoryController::class)->middleware('auth');
Route::resource('banner', BannerController::class)->middleware('auth');
Route::resource('rolepermissions', RolePermissionController::class)->middleware('auth');
Route::resource('requirement', RequirementController::class)->middleware('auth');
Route::resource('shop', ShopController::class)->middleware('auth');

Route::get('ban-users', [UserController::class, 'Banindex'])->name('ban-user')->middleware('auth');
// routes/web.php
Route::post('/notifications/store', [UserController::class, 'storeNotification'])->name('notifications.store');
Route::get('/notifications/form', [UserController::class, 'storeNotificationform'])->name('notifications.form');
Route::post('user/status', [UserController::class, 'updateStatus'])->name('userall.updateStatus')->middleware('auth');
Route::get('change-password', [UserController::class, 'changePassfrm'])->name('userall.change-password-frm')->middleware('auth');
Route::post('user-change-password', [UserController::class, 'changePassWord'])->name('userall.change-password')->middleware('auth');
Route::get('shopowner-add', [StaffController::class, 'createowner'])->name('shopowner')->middleware('auth');
Route::get('shopowner/{id}', [StaffController::class, 'editowner'])->name('shopowneredit')->middleware('auth');
Route::get('shopowner-details/{id}', [StaffController::class, 'viewowner'])->name('shopownerview')->middleware('auth');
Route::get('shopowner-index', [StaffController::class, 'indexowner'])->name('shopownerindex')->middleware('auth');
//Update User Details
Route::post('/update-profile/{id}', [App\Http\Controllers\HomeController::class, 'updateProfile'])->name('updateProfile')->middleware('auth');
Route::post('/update-password/{id}', [App\Http\Controllers\HomeController::class, 'updatePassword'])->name('updatePassword')->middleware('auth');
// Admin Dynamic Pricing & Registration Settings
Route::get('/admin/pricing-settings', [\App\Http\Controllers\Api\AppConfigController::class, 'adminPricingView'])->name('admin.pricing.settings')->middleware('auth');
Route::post('/admin/pricing-settings', [\App\Http\Controllers\Api\AppConfigController::class, 'adminPricingSave'])->name('admin.pricing.settings.save')->middleware('auth');

Route::get('{any}', [App\Http\Controllers\HomeController::class, 'index'])->name('index')->middleware('auth');



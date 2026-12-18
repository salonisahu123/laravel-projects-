<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\RazorpaySubscription;
use App\Models\PaymentDetail;
use App\Http\Controllers\BackendController\ShopController;
use App\Http\Controllers\BackendController\BannerController;
use App\Http\Controllers\BackendController\CategoryController;
use App\Http\Controllers\BackendController\UserController;
use App\Http\Controllers\BackendController\RequirementController;
use App\Http\Controllers\BackendController\SubcategoryController;
use App\Http\Controllers\BackendController\SupportController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\ForgotPasswordApiController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\FirebaseNotificationController;

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\BackendController\WalletController;


use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\loginApiController;
use App\Http\Controllers\Api\shopApiController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\AppConfigController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



// Dynamic Pricing & Registration Config APIs
Route::get('/app-config', [AppConfigController::class, 'getAppConfig']);
Route::get('/check-category-fee', [AppConfigController::class, 'checkCategoryFee']);
Route::post('/admin/update-app-config', [AppConfigController::class, 'updateAppConfig']);

// Subscription APIs
Route::get('/user-active-subscription/{user_id}', [SubscriptionController::class, 'userActiveSubscription']);
Route::match(['get', 'post'], '/check-subscription-status', [SubscriptionController::class, 'checkSubscriptionStatus']);

Route::post('review/store',[ReviewController::class,'store']);

Route::get('reviews/shop/{shop_id}',[ReviewController::class,'getByShop']);

Route::post('wallet-withdraw', [SubscriptionController::class, 'withdraw']);
Route::post('/razorpay/webhook', [SubscriptionController::class, 'webhook']);
Route::post('/convert-coins/{user}', 
    [loginApiController::class, 'convertCoins']
);
Route::get('/user-details/{id}', [loginApiController::class, 'getUserDetailsById']);
Route::post('/create-order', [PaymentController::class, 'createOrder']);
    Route::post('/create-wallet-order', [PaymentController::class, 'createWalletOrder']);
Route::post('/verify-payment', [PaymentController::class, 'verifyPayment']);
Route::post('/create-subscription', [SubscriptionController::class, 'createSubscription']);
// Route::post(
//     '/verify-subscription',
//     [SubscriptionController::class, 'verifySubscription']
// );
Route::get('/hello-test', function () {
    return 'API Working';
});
Route::get('/test-renewal/{subscriptionId}', function ($subscriptionId) {

    $subscription = RazorpaySubscription::where(
        'razorpay_subscription_id',
        $subscriptionId
    )->firstOrFail();

    $payment = PaymentDetail::create([
        'user_id' => $subscription->user_id,
        'razorpay_subscription_id' => $subscriptionId,
        'razorpay_payment_id' => 'TEST_' . time(),
        'amount' => 999,
        'payment_status' => 'paid',
        'payment_type' => 'subscription',
        'plan_name' => $subscription->plan_name,
        'plan_duration' => 1,
        'plan_duration_type' => 'year'
    ]);

    \App\Http\Controllers\SubscriptionController::activatePlan($payment);

    return 'Renewal tested';
});

Route::get('/profile/{user_id}', [loginApiController::class, 'profile']);
Route::post('/store-user', [loginApiController::class, 'store']);
Route::post('/shopowner/login', [loginApiController::class, 'shopOwnerLogin']);
Route::get('/user-wallet/{id}', [loginApiController::class, 'walletDetails']);

Route::post('/shops/store', [shopApiController::class, 'store']);
Route::post('/shops/update/{id}', [shopApiController::class, 'update']);
Route::get('/shops/owner/{shop_owner_id}', [shopApiController::class, 'shopListByOwner']);
Route::get('/shops/status/owner/{shop_owner_id}', [shopApiController::class, 'shopListByOwnerStatus']);
Route::get('/shop/details/{shop_id}', [shopApiController::class, 'shopDetailsById']);

Route::post('shop-visit', [LeadController::class, 'storeShopVisit']);
Route::get('shop-visits-by-shop/{shop_id}', [LeadController::class, 'getShopVisits']);

Route::get('requirement-shop/{shop_id}', [LeadController::class, 'indexlead']);

Route::get('leads-by-owner/{owner_id}', [LeadController::class, 'index']);
Route::post('leads', [LeadController::class, 'store']);
Route::get('lead/{id}', [LeadController::class, 'show']);
Route::put('lead/{id}', [LeadController::class, 'update']);
Route::delete('lead/{id}', [LeadController::class, 'destroy']);


Route::prefix('wallets')->group(function () {
    Route::post('/', [WalletController::class, 'store']);
    Route::get('/', [WalletController::class, 'index']);
    Route::get('/user/{user_id}', [WalletController::class, 'getByUserId']);
});


Route::get('/test-email', function () {
    try {
        Mail::raw('This is a test email', function ($message) {
            $message->to('patilaishwarya318@gmail.com')
                ->subject('Test Email');
        });
        return 'Email Sent!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/location-banners-api', [LocationApiController::class, 'apiShopsByLocation']);
Route::get('/location-all', [LocationApiController::class, 'getAllLocations']);


Route::get('/validate-referral/{code}', [UserController::class, 'validateReferralCodeGet']);



Route::post('/send-test-notification', [NotificationController::class, 'sendTestNotification']);


Route::post('/password/forgot', [ResetPasswordController::class, 'sendResetLinkEmail']);
Route::post('/password/reset', [ResetPasswordController::class, 'reset']);



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/shop/{shop}/like', [ShopController::class, 'likeShop']);
Route::post('/renew-subscription-shop', [ShopController::class, 'renewShopSubscriptionApi']);
Route::post('/send-notification', [FirebaseNotificationController::class, 'testNotification']);


Route::post('send-reset-link', [ForgotPasswordApiController::class, 'sendResetLinkEmail']);
Route::post('/forgot-password-api', [ForgotPasswordApiController::class, 'sendResetLinkEmail']);

Route::post('/support-query', [SupportController::class, 'store']);
Route::get('/shop-search/{search_input}', [ShopController::class, 'SearchApi']);
Route::get('/all-subcategory', [ShopController::class, 'allSubcategory']);
Route::get('/requirements-get-byowner/{owner_id}', [RequirementController::class, 'showApi']);
Route::post('/shop-add', [ShopController::class, 'storeApi']);
Route::post('/requirements-add', [RequirementController::class, 'store']);
Route::post('/shop-data-update/{id}', [ShopController::class, 'updateApi']);
Route::get('/shop-data-delete/{id}', [ShopController::class, 'destroyApii']);
Route::get('banners-get', [BannerController::class, 'indexApi']);
Route::get('city-get', [ShopController::class, 'CityApi']);
Route::get('shop-by-city/{city_name}', [ShopController::class, 'CityShopApi']);
Route::get('shopdetails/{id}', [ShopController::class, 'showApi']);
Route::get('related-shops/{cat_id}', [ShopController::class, 'shopbycat']);
Route::get('related-Sub-cat-shops/{subcat_id}', [ShopController::class, 'shopbySubcat']);
Route::get('all-shops', [ShopController::class, 'indexApi']);
Route::get('all-categories', [CategoryController::class, 'indexApi']);
Route::post('user-login', [LoginController::class, 'loginNew']);
Route::post('user-register', [UserController::class, 'storeApi']);
Route::post('forgot-password-new', [LoginController::class, 'forgotPassword']);
// Route::post('reset-password-new', [LoginController::class, 'resetPassword']);
Route::get('reset-password/{token}', [LoginController::class, 'showResetPasswordForm'])->name('reset.password.form');
Route::post('reset-password', [LoginController::class, 'resetPassword'])->name('reset.password.submit');
Route::get('/test-email', function () {
    Mail::raw('This is a test email.', function ($message) {
        $message->to('yogeshjharbade03@gmail.com')
                ->subject('Test Email');
    });
    return 'Test email sent!';
});

Route::get('/subcategories-by-cat/{category_id}', [SubcategoryController::class, 'getSubcategoriesByCategory']);

Route::post('/user/update/{id}', [UserController::class, 'updateApi']);
Route::post('/get-notification', [ShopController::class, 'getNotification']);


Route::post('/purchase-package', [PaymentController::class, 'purchasePackage']);
Route::get('/get-user', [LoginController::class, 'getUser']);
Route::post('/get-payment-history', [PaymentController::class, 'getPaymentHistory']);
Route::get('/wallet-transactions/{user_id}', [PaymentController::class, 'getWalletHistory']);


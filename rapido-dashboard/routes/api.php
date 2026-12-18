<?php

use App\Http\Controllers\Api\Driver\DriverAuthController;
use App\Http\Controllers\Api\Driver\DriverDutyController;
use App\Http\Controllers\Api\Driver\DriverIncentiveController;
use App\Http\Controllers\Api\Driver\DriverKycController;
use App\Http\Controllers\Api\Driver\DriverLedgerController;
use App\Http\Controllers\Api\Driver\DriverNotificationApiController;
use App\Http\Controllers\Api\Driver\DriverParcelController;
use App\Http\Controllers\Api\Driver\DriverProfileController;
use App\Http\Controllers\Api\Driver\DriverRealtimeEventController;
use App\Http\Controllers\Api\Driver\DriverSafetyController;
use App\Http\Controllers\Api\Driver\DriverSupportController;
use App\Http\Controllers\Api\Driver\DriverTripController;
use App\Http\Controllers\Api\Driver\DriverVehicleController;
use App\Http\Controllers\Api\Driver\DriverWalletController;
use App\Http\Controllers\Api\User\UserAuthController;
use App\Http\Controllers\Api\User\UserHomeController;
use App\Http\Controllers\Api\User\UserRideController;
use App\Http\Controllers\Api\User\UserScheduleController;
use App\Http\Controllers\Api\User\UserParcelController;
use App\Http\Controllers\Api\User\UserProfileController;
use App\Http\Controllers\Api\User\UserTripController;
use App\Http\Controllers\Api\User\UserWalletController;
use App\Http\Controllers\Api\User\UserOrderHistoryController;
use App\Http\Controllers\Api\User\UserSafetyInsuranceController;
use App\Http\Controllers\Api\User\UserSupportNotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Etiop Captain / Driver Mobile Application API Routes
|--------------------------------------------------------------------------
| Base URL: https://api.etiop.in/api/v1 (prefixed via bootstrap/app.php)
| Protocol: REST + JWT Bearer Auth (guard: driver-api)
| Total Endpoints: 58 (57 Master Index + 1 Screen 12 Detail Endpoint)
|--------------------------------------------------------------------------
*/

// Health Check
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'service' => 'Etiop Captain Mobile API',
        'version' => 'v1.0.0',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// A. Public / 
// Authentication & Onboarding Routes
Route::prefix('driver/auth')->group(function () {
    Route::post('/send-otp', [DriverAuthController::class, 'sendOtp']);
    Route::post('/verify-otp', [DriverAuthController::class, 'verifyOtp']);
    Route::post('/register', [DriverAuthController::class, 'register']);
    Route::post('/forgot-password', [DriverAuthController::class, 'forgotPassword']);
});

// B. Authenticated Driver Routes (Protected by JWT Guard: driver-api)
Route::middleware(['auth:driver-api', 'token.guard:driver-api'])->prefix('driver')->group(function () {

    // 1. Session, Security & Token Management
    Route::prefix('auth')->group(function () {
        Route::post('/refresh-token', [DriverAuthController::class, 'refreshToken']);
        Route::post('/fcm-token', [DriverAuthController::class, 'updateFcmToken']);
        Route::post('/logout', [DriverAuthController::class, 'logout']);
        Route::post('/delete-account', [DriverAuthController::class, 'deleteAccount']);
    });

    // 2. KYC & Document Verification
    Route::prefix('kyc')->group(function () {
        Route::get('/status', [DriverKycController::class, 'status']);
        Route::post('/upload', [DriverKycController::class, 'upload']);
    });

    // 3. Captain Profile
    Route::prefix('profile')->group(function () {
        Route::match(['get', 'post'], '/', [DriverProfileController::class, 'handleProfile']);
        Route::put('/', [DriverProfileController::class, 'update']);
    });

    // 4. Online/Offline Duty, Summary & Live GPS Telemetry
    Route::prefix('duty')->group(function () {
        Route::post('/toggle', [DriverDutyController::class, 'toggle']);
        Route::get('/summary', [DriverDutyController::class, 'summary']);
        Route::post('/telemetry', [DriverDutyController::class, 'telemetry']);
        Route::post('/destination-filter', [DriverDutyController::class, 'setDestinationFilter']);
        Route::delete('/destination-filter', [DriverDutyController::class, 'disableDestinationFilter']);
        Route::post('/pause', [DriverDutyController::class, 'pauseDuty']);
        Route::post('/resume', [DriverDutyController::class, 'resumeDuty']);
        Route::post('/safety-check', [DriverDutyController::class, 'safetyCheck']);
    });
    Route::post('/location', [DriverDutyController::class, 'telemetry']);

    // 5. Radar, Hotzones & Surge Pricing
    Route::get('/hotzones/surge-zones', [DriverDutyController::class, 'surgeZones']);

    // 6. Mobile Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [DriverNotificationApiController::class, 'index']);
        Route::patch('/mark-read', [DriverNotificationApiController::class, 'markRead']);
    });

    // 7. Rides, Trips & Deliveries Management
    Route::prefix('trips')->group(function () {
        Route::get('/active', [DriverTripController::class, 'activeTrip']);
        Route::get('/pending-offers', [DriverTripController::class, 'pendingOffers']);
        Route::get('/my-deliveries', [DriverTripController::class, 'myDeliveries']);
        Route::get('/history', [DriverTripController::class, 'history']);

        // Single Trip Actions
        Route::get('/{bookingId}', [DriverTripController::class, 'show']);
        Route::post('/{bookingId}/accept', [DriverTripController::class, 'accept']);
        Route::post('/{bookingId}/reject', [DriverTripController::class, 'reject']);
        Route::patch('/{bookingId}/status', [DriverTripController::class, 'updateStatus']);
        Route::post('/{bookingId}/verify-start-otp', [DriverTripController::class, 'verifyStartOtp']);
        Route::post('/{bookingId}/complete-trip', [DriverTripController::class, 'completeTrip']);
        Route::post('/{bookingId}/add-toll-parking', [DriverTripController::class, 'addTollParking']);
        Route::post('/{bookingId}/claim-cancellation-fee', [DriverTripController::class, 'claimCancellationFee']);
        Route::post('/{bookingId}/call-mask', [DriverTripController::class, 'callMask']);
        Route::post('/{bookingId}/chat/quick-reply', [DriverTripController::class, 'quickReply']);
        Route::get('/{bookingId}/chat/history', [DriverTripController::class, 'chatHistory']);
        Route::post('/{bookingId}/collect-cash', [DriverTripController::class, 'collectCash']);
        Route::post('/{bookingId}/collect-cash/qr-generate', [DriverTripController::class, 'generateFareQr']);
        Route::get('/{bookingId}/invoice', [DriverTripController::class, 'invoice']);
        Route::post('/{bookingId}/rate-rider', [DriverTripController::class, 'rateRider']);
        Route::post('/{bookingId}/cancel', [DriverTripController::class, 'cancel']);
        Route::get('/{bookingId}/chat', [DriverTripController::class, 'getChat']);
        Route::post('/{bookingId}/chat', [DriverTripController::class, 'sendChat']);
    });

    // 7b. Server-Side Route Directions & Encoded Polyline Proxy
    Route::get('/routes/polyline', [DriverTripController::class, 'polylineProxy']);

    // 8. Scheduled Rides Queue
    Route::get('/scheduled', [DriverTripController::class, 'scheduledRides']);

    // 9. Parcel Delivery Module
    Route::prefix('parcels')->group(function () {
        Route::post('/create-order', [DriverParcelController::class, 'createOrder']);
        Route::match(['post', 'patch'], '/{bookingId}/verify-pickup', [DriverParcelController::class, 'verifyPickup']);
        Route::match(['post', 'patch'], '/{bookingId}/verify-delivery', [DriverParcelController::class, 'verifyDelivery']);
        Route::post('/{bookingId}/upload-pod', [DriverParcelController::class, 'uploadPod']);
    });

    // 10. Vehicle Management (Max 2 Vehicles Rule)
    Route::prefix('vehicles')->group(function () {
        Route::get('/', [DriverVehicleController::class, 'index']);
        Route::post('/', [DriverVehicleController::class, 'store']);
        Route::match(['put', 'post'], '/{id}', [DriverVehicleController::class, 'update']);
        Route::delete('/{id}', [DriverVehicleController::class, 'destroy']);
        Route::patch('/{id}/set-active', [DriverVehicleController::class, 'setActive']);
    });

    // 11. Wallet, Bank Accounts & Payouts
    Route::prefix('wallet')->group(function () {
        Route::get('/balance', [DriverWalletController::class, 'balance']);
        Route::get('/earnings-chart', [DriverWalletController::class, 'earningsChart']);
        Route::post('/cashout', [DriverWalletController::class, 'cashout']);
        Route::get('/bank-accounts', [DriverWalletController::class, 'getBankAccounts']);
        Route::post('/bank-accounts', [DriverWalletController::class, 'addBankAccount']);
        Route::delete('/bank-accounts/{id}', [DriverWalletController::class, 'deleteBankAccount']);
        Route::post('/bank-accounts/penny-drop', [DriverWalletController::class, 'pennyDrop']);
        Route::post('/instant-upi-payout', [DriverWalletController::class, 'instantUpiPayout']);
        Route::get('/payout-status/{payoutId}', [DriverWalletController::class, 'payoutStatus']);
        Route::get('/statement', [DriverWalletController::class, 'statement']);
        Route::get('/statement/print', [DriverWalletController::class, 'printStatement']);
        Route::get('/transactions', [DriverWalletController::class, 'transactions']);
    });

    // 12. Incentives & Performance Ratings
    Route::prefix('incentives')->group(function () {
        Route::get('/daily-targets', [DriverIncentiveController::class, 'dailyTargets']);
        Route::post('/claim-tier', [DriverIncentiveController::class, 'claimTier']);
        Route::get('/ratings', [DriverIncentiveController::class, 'ratings']);
    });

    // 13. Helpdesk & Support Tickets
    Route::prefix('support')->group(function () {
        Route::get('/faqs', [DriverSupportController::class, 'faqs']);
        Route::post('/ticket', [DriverSupportController::class, 'createTicket']);
        Route::get('/tickets', [DriverSupportController::class, 'getTickets']);
    });

    // 14. Expense Ledger
    Route::prefix('tools/ledger')->group(function () {
        Route::get('/', [DriverLedgerController::class, 'index']);
        Route::post('/entry', [DriverLedgerController::class, 'store']);
    });

    // 15. Safety & Emergency SOS
    Route::prefix('safety')->group(function () {
        Route::get('/emergency-contacts', [DriverSafetyController::class, 'emergencyContacts']);
        Route::post('/sos-trigger', [DriverSafetyController::class, 'triggerSos']);
        Route::post('/sos-cancel', [DriverSafetyController::class, 'cancelSos']);
        Route::post('/incident-report', [DriverSafetyController::class, 'incidentReport']);
    });

    // 16. Real-Time Socket / Push Events
    Route::prefix('realtime')->group(function () {
        Route::get('/events', [DriverRealtimeEventController::class, 'specification']);
        Route::post('/simulate', [DriverRealtimeEventController::class, 'simulate']);
        Route::get('/stream', [DriverRealtimeEventController::class, 'stream']);
        Route::post('/telemetry-ping', [DriverRealtimeEventController::class, 'telemetryPing']);
        Route::post('/offer-respond', [DriverRealtimeEventController::class, 'offerRespond']);
        Route::post('/trip-status-update', [DriverRealtimeEventController::class, 'tripStatusUpdate']);
    });
});

/*
|-----------------------------------------------------------------------
Etiop User / Passenger Mobile Application API Routes (Specification v2.4.0)
|--------------------------------------------------------------------------
*/

// User Module 1: Authentication & Onboarding (Guest Routes)
Route::get('/app/config', [UserHomeController::class, 'appConfig']);
Route::get('/config', [UserHomeController::class, 'appConfig']);
Route::post('/user/trips/estimate-fare', [UserTripController::class, 'estimateFare']);
Route::post('/trips/estimate-fare', [UserTripController::class, 'estimateFare']);

Route::prefix('auth')->group(function () {
    Route::post('/send-otp', [UserAuthController::class, 'sendOtp']);
    Route::post('/verify-otp', [UserAuthController::class, 'verifyOtp']);
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/refresh-token', [UserAuthController::class, 'refreshToken']);
});

// User Authenticated Routes (Guard: user-api)
Route::middleware(['auth:user-api', 'token.guard:user-api'])->group(function () {
    // Module 1: Auth Session Management
    Route::post('/auth/logout', [UserAuthController::class, 'logout']);
    Route::delete('/users/me', [UserAuthController::class, 'deleteAccount']);

    // Module 2: Home Screen & Geolocation Services
    Route::get('/cities/available', [UserHomeController::class, 'availableCities']);
    Route::get('/telemetry/city-fleet', [UserHomeController::class, 'cityFleetTelemetry']);
    Route::get('/routes/popular', [UserHomeController::class, 'popularRoutes']);
    Route::get('/locations/autocomplete', [UserHomeController::class, 'locationsAutocomplete']);
    Route::get('/locations/reverse-geocode', [UserHomeController::class, 'reverseGeocode']);
    Route::get('/user/nearby-drivers', [UserHomeController::class, 'nearbyDrivers']);

    // Module 3: Rides (APIs 12 - 23)
    Route::post('/rides/available-fleet', [UserRideController::class, 'availableFleet']);
    Route::get('/rides/cancellation-reasons', [UserRideController::class, 'cancellationReasons']);
    Route::post('/rides/fare-estimate', [UserRideController::class, 'fareEstimate']);
    Route::post('/promos/validate', [UserRideController::class, 'validatePromo']);
    Route::post('/rides/book-instant', [UserRideController::class, 'bookInstant']);
    Route::post('/rides/{bookingId}/cancel-search', [UserRideController::class, 'cancelSearch']);
    Route::get('/rides/{bookingId}/active', [UserRideController::class, 'activeTrip']);
    Route::get('/rides/{bookingId}/stream', [UserRideController::class, 'streamTelemetry']);
    Route::get('/ws/v1/rides/{bookingId}', [UserRideController::class, 'streamTelemetry']);
    Route::get('/rides/{bookingId}/driver-location', [UserRideController::class, 'driverLocation']);
    Route::get('/rides/{bookingId}/chat-history', [UserRideController::class, 'chatHistory']);
    Route::post('/rides/{bookingId}/chat', [UserRideController::class, 'sendChat']);
    Route::post('/safety/sos', [UserRideController::class, 'triggerSos']);
    Route::post('/rides/{bookingId}/rate-and-tip', [UserRideController::class, 'rateAndTip']);
    Route::post('/rides/{bookingId}/tip', [UserRideController::class, 'sendTip']);
    Route::get('/rides/{bookingId}/invoice-pdf', [UserRideController::class, 'downloadInvoicePdf']);

    // PART D: Customer / User App Compatibility Endpoints (Matching System & FSM Sync)
    Route::prefix('user/trips')->group(function () {
        Route::post('/estimate-fare', [UserTripController::class, 'estimateFare']);
        Route::post('/book', [UserTripController::class, 'book']);
        Route::get('/{tripId}/live-tracking', [UserTripController::class, 'liveTracking']);
        Route::post('/{tripId}/cancel', [UserTripController::class, 'cancel']);
        Route::post('/{tripId}/rate-and-tip', [UserTripController::class, 'rateAndTip']);
    });
    Route::prefix('trips')->group(function () {
        Route::post('/estimate-fare', [UserTripController::class, 'estimateFare']);
        Route::post('/book', [UserTripController::class, 'book']);
        Route::get('/{tripId}/live-tracking', [UserTripController::class, 'liveTracking']);
        Route::post('/{tripId}/cancel', [UserTripController::class, 'cancel']);
        Route::post('/{tripId}/rate-and-tip', [UserTripController::class, 'rateAndTip']);
    });


    // Module 4: Advance Scheduled Reservations (APIs 24 - 27)
    Route::post('/rides/schedule-reservation', [UserScheduleController::class, 'scheduleReservation']);
    Route::get('/rides/scheduled-list', [UserScheduleController::class, 'scheduledList']);
    Route::patch('/rides/{bookingId}/reschedule', [UserScheduleController::class, 'reschedule']);
    Route::post('/rides/{bookingId}/cancel', [UserScheduleController::class, 'cancelScheduled']);

    // Module 5: Parcel Logistics & Dual-OTP Doorstep Delivery (APIs 28 - 36)
    Route::post('/parcels/available-fleet', [UserParcelController::class, 'availableFleet']);
    Route::post('/parcels/route-matrix', [UserParcelController::class, 'routeMatrix']);
    Route::get('/parcels/config-matrix', [UserParcelController::class, 'configMatrix']);
    Route::post('/parcels/book-order', [UserParcelController::class, 'bookOrder']);
    Route::post('/parcels/{bookingId}/cancel', [UserParcelController::class, 'cancelOrder']);
    Route::get('/parcels/{bookingId}/track', [UserParcelController::class, 'trackOrder']);
    Route::get('/parcels/{bookingId}/stream', [UserParcelController::class, 'streamTelemetry']);
    Route::get('/ws/v1/parcels/{bookingId}', [UserParcelController::class, 'streamTelemetry']);
    Route::post('/parcels/{bookingId}/generate-share-link', [UserParcelController::class, 'generateShareLink']);
    Route::get('/parcels/{bookingId}/pod-slip', [UserParcelController::class, 'podSlip']);
    Route::get('/parcels/{bookingId}/invoice-pdf', [UserParcelController::class, 'invoicePdf']);
    Route::post('/parcels/{bookingId}/rate', [UserParcelController::class, 'rateCourier']);

    // Module 6: User Profile & Saved Addresses (APIs 37 - 42)
    Route::post('/users/fcm-token', [UserProfileController::class, 'updateFcmToken']);
    Route::post('/auth/fcm-token', [UserProfileController::class, 'updateFcmToken']);
    Route::get('/users/me', [UserProfileController::class, 'show']);
    Route::put('/users/me', [UserProfileController::class, 'update']);
    Route::post('/users/avatar', [UserProfileController::class, 'uploadAvatar']);
    Route::get('/users/saved-addresses', [UserProfileController::class, 'getSavedAddresses']);
    Route::post('/users/saved-addresses', [UserProfileController::class, 'addSavedAddress']);
    Route::delete('/users/saved-addresses/{addressId}', [UserProfileController::class, 'deleteSavedAddress']);
    Route::get('/users/emergency-contacts', [UserProfileController::class, 'getEmergencyContacts']);
    Route::post('/users/emergency-contacts', [UserProfileController::class, 'addEmergencyContact']);
    Route::match(['delete', 'post'], '/users/emergency-contacts/{id}', [UserProfileController::class, 'deleteEmergencyContact']);

    // Module 6: Wallet & In-App Payments (APIs 43 - 45)
    Route::post('/wallet/topup/initiate', [UserWalletController::class, 'initiateTopup']);
    Route::post('/wallet/topup/verify', [UserWalletController::class, 'verifyTopup']);
    Route::get('/wallet/transactions', [UserWalletController::class, 'transactions']);

    // Module 7: Orders History & Cold-Start Recovery (APIs 46 - 47)
    Route::get('/users/active-bookings', [UserOrderHistoryController::class, 'activeBookings']);
    Route::get('/orders/history', [UserOrderHistoryController::class, 'history']);

    // Module 8: Safety & Transit Insurance Claims (APIs 48 - 50)
    Route::post('/safety/share-trip', [UserSafetyInsuranceController::class, 'shareTrip']);
    Route::post('/insurance/claims', [UserSafetyInsuranceController::class, 'fileClaim']);
    Route::get('/insurance/claims/{claimId}', [UserSafetyInsuranceController::class, 'claimStatus']);

    // Module 9: Notifications & Support Helpdesk (APIs 51 - 55)
    Route::get('/notifications/unread-count', [UserSupportNotificationController::class, 'unreadCount']);
    Route::match(['patch', 'post'], '/notifications/read-all', [UserSupportNotificationController::class, 'markAllAsRead']);
    Route::match(['delete', 'post'], '/notifications/clear-all', [UserSupportNotificationController::class, 'clearAll']);
    Route::get('/notifications', [UserSupportNotificationController::class, 'getNotifications']);
    Route::delete('/notifications', [UserSupportNotificationController::class, 'clearAll']);
    Route::patch('/notifications/{id}/read', [UserSupportNotificationController::class, 'markNotificationAsRead']);
    Route::match(['delete', 'post'], '/notifications/{id}', [UserSupportNotificationController::class, 'destroy']);
    Route::get('/support/faqs', [UserSupportNotificationController::class, 'getFaqs']);
    Route::post('/support/tickets', [UserSupportNotificationController::class, 'createTicket']);
    Route::post('/support/upload-evidence', [UserSupportNotificationController::class, 'uploadEvidence']);
});



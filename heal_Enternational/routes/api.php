<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController ;
use App\Http\Controllers\Api\ClientApiController;
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\DocumentApiController;
use App\Http\Controllers\Api\MessageApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\PortalSyncApiController;
use App\Http\Controllers\Api\ConversationApiController;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| AUTH APIs
|--------------------------------------------------------------------------
*/
Route::prefix('v1/auth')->group(function () {
    
    // Client APIs
    Route::post('/send-otp', [AuthApiController::class, 'sendOtp']);
    Route::post('/verify-otp', [AuthApiController::class, 'verifyOtp']);
    
    // Staff APIs
    Route::post('/login', [AuthApiController::class, 'staffLogin']);
    Route::post('/verify-staff-otp', [AuthApiController::class, 'verifyStaffOtp']);
    
    // Common for both client + staff
    Route::post('/refresh', [AuthApiController::class, 'refresh']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
    
    Route::post('/forgot-password', [AuthApiController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);
});

/*
|--------------------------------------------------------------------------
| CLIENT SELF APIs (IMPORTANT / ME SYSTEM)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->prefix('v1/clients/me')->group(function () {

    // CLIENT
    Route::get('/', [ClientApiController::class, 'me']);
    Route::put('/', [ClientApiController::class, 'updateMe']);
    Route::put('/change-password', [ClientApiController::class, 'changePassword']);

    // PROJECT
    Route::get('/project', [ProjectApiController::class, 'myProject']);
    Route::get('/status', [ProjectApiController::class, 'status']);

    // DOCUMENTS
    Route::get('/documents', [DocumentApiController::class, 'myDocuments']);
    Route::post('/documents/{docId}/upload', [DocumentApiController::class, 'upload']);
    Route::post('/documents/{docId}/reupload', [DocumentApiController::class, 'reupload']);

    // QUERIES
    Route::get('/queries', [ClientApiController::class, 'myQueries']);
    Route::post('/queries/{queryId}/response', [ClientApiController::class, 'submitQueryResponse']);
    
    Route::get('/messages', [MessageApiController::class, 'messages']);
    Route::post('/messages/send', [MessageApiController::class, 'sendMessage']);
    Route::put('/messages/{messageId}/read', [MessageApiController::class, 'markClientMessageRead']);
    
    // NOTIFICATIONS MODULE
    Route::get('/notifications', [NotificationApiController::class, 'getNotifications']);
    Route::put('/notifications/{id}/read', [NotificationApiController::class, 'markAsRead']);
    
    // NOTIFICATION PREFERENCES
    Route::get('/notification-preferences', [ClientApiController::class, 'getNotificationPreferences']);
    Route::put('/notification-preferences', [ClientApiController::class, 'updateNotificationPreferences']);
    
    // FCM TOKEN
    Route::put('/fcm-token', [ClientApiController::class, 'updateFcmToken']);
    
    //ACTIVITY
    Route::get('/activity', [ClientApiController::class, 'activity']);
    
    //FORMS
    Route::get('/forms', [ClientApiController::class, 'myForms']);
    Route::get('/forms/{formId}/download', [ClientApiController::class, 'downloadForm']);

});

Route::middleware('auth:api')->prefix('v1/staff')->group(function () {

    Route::get('/clients/{clientId}/documents', [DocumentApiController::class, 'getClientDocuments']);
    Route::post('/projects/{projectId}/documents/{docId}/verify', [DocumentApiController::class, 'verifyDocument']);
    Route::post('/projects/{projectId}/documents/{docId}/reject', [DocumentApiController::class, 'rejectDocument']);
    Route::post('/projects/{projectId}/documents/upload', [DocumentApiController::class, 'uploadOnBehalf']);

});

Route::middleware('portal.sync.token')->prefix('internal/portal-sync')->group(function () {
    
    Route::get('/projects', [PortalSyncApiController::class, 'projects']);
    Route::post('/result', [PortalSyncApiController::class, 'storeResult']);
    
});

/*
|--------------------------------------------------------------------------
| CONVERSATION & READ RECEIPT APIs
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    Route::patch('/messages/{messageId}/read', [ConversationApiController::class, 'markMessageRead']);
    Route::patch('/conversations/{conversationId}/read', [ConversationApiController::class, 'markConversationRead']);
    Route::get('/conversations/{conversationId}/messages', [ConversationApiController::class, 'getMessages']);
    Route::get('/conversations/{conversationId}/read-receipts', [ConversationApiController::class, 'getReadReceipts']);

    // v1 prefix alias for API consistency
    Route::prefix('v1')->group(function () {
        Route::patch('/messages/{messageId}/read', [ConversationApiController::class, 'markMessageRead']);
        Route::patch('/conversations/{conversationId}/read', [ConversationApiController::class, 'markConversationRead']);
        Route::get('/conversations/{conversationId}/messages', [ConversationApiController::class, 'getMessages']);
        Route::get('/conversations/{conversationId}/read-receipts', [ConversationApiController::class, 'getReadReceipts']);
    });
});




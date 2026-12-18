<?php

use App\Http\Controllers\Api\TimesheetApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LabelController;
use App\Http\Controllers\Api\LeadFollowController;
use App\Http\Controllers\Api\LeadApiController;
use App\Http\Controllers\Api\FacebookLeadController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\CallDetailApiController;
use App\Http\Controllers\Api\OpportunityNoteApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ✅ Auth user test
Route::middleware('auth')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| 🔐 PROTECTED ROUTES (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(function () {

    // ===============================
    // 🔹 LABEL MODULE
    // ===============================
    Route::get('/labels', [LabelController::class, 'index']);
    Route::post('/labels', [LabelController::class, 'store']);
    Route::put('/labels/{id}', [LabelController::class, 'update']);
    Route::delete('/labels/{id}', [LabelController::class, 'destroy']);

    // ===============================
    // 🔹 OPPORTUNITY NOTES
    // ===============================
    Route::post('/opportunity-status-change/{id}', [OpportunityNoteApiController::class, 'updateStatus']);

    Route::prefix('opportunity-notes')->group(function () {
        Route::get('/', [OpportunityNoteApiController::class, 'index'])->name('api.opportunity-notes.index');
        Route::post('/store', [OpportunityNoteApiController::class, 'store'])->name('api.opportunity-notes.store');
        Route::get('/{id}', [OpportunityNoteApiController::class, 'show'])->name('api.opportunity-notes.show');
        Route::put('/update/{id}', [OpportunityNoteApiController::class, 'update'])->name('api.opportunity-notes.update');
        Route::delete('/destroy/{id}', [OpportunityNoteApiController::class, 'destroy'])->name('api.opportunity-notes.destroy');
    });

    // ===============================
    // 🔹 CALL DETAILS
    // ===============================
    Route::prefix('call-details')->group(function () {
        Route::post('/store', [CallDetailApiController::class, 'store'])->name('api.call-details.store');
        Route::get('/load', [CallDetailApiController::class, 'index'])->name('api.call-details.index');
        Route::put('/update/{id}', [CallDetailApiController::class, 'update'])->name('api.call-details.update');
        Route::delete('/destroy/{id}', [CallDetailApiController::class, 'destroy'])->name('api.call-details.destroy');
    });

    // ===============================
    // 🔹 TASK API
    // ===============================
    Route::post('/tasks', [TaskApiController::class, 'store'])->name('apitask.store');
    Route::get('/fetch-tasks', [TaskApiController::class, 'fetchTasks']);

    // ===============================
    // 🔹 TIMESHEET
    // ===============================
    Route::get('/timesheet-data', [TimesheetApiController::class, 'getTimesheetData']);

    // ===============================
    // 🔹 LEADS
    // ===============================
    Route::post('/lead-follows', [LeadFollowController::class, 'store']);
    Route::post('/create-lead', [LeadApiController::class, 'store']);

    // ===============================
    // 🔹 FACEBOOK LEADS
    // ===============================
    Route::get('/facebook-leads', [FacebookLeadController::class,'fetchLeads']);
    Route::post('/facebook-leads', [FacebookLeadController::class,'fetchLeads']);

});
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PatientJourneyController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/pre-cancel-component', [PatientJourneyController::class, 'preCancelComponent'])
        ->name('api.pre.cancel.component');
    Route::post('/patient-journey/cancel-component', [PatientJourneyController::class, 'cancelComponent'])->name('api.cancel.component');
    Route::post('/patient-journey/return-component', [PatientJourneyController::class, 'returnComponent'])->name('api.return.component');

    Route::get(
      '/pricing/existing-names',
      [AdminController::class, 'getExistingNames']
    )->name('pricing.existingNames');
});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZoomWebhookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/zoom/notification', [ZoomWebhookController::class, 'handle']);

Route::get('/check-secret', function () {
    return config('services.zoom.webhook_secret');
});

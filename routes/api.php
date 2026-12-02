<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\RegistrationController;
use Illuminate\Support\Facades\Route;

// Final URLs: /api/v1/...
Route::prefix('v1')->group(function () {
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/organizers/{organizerSlug}/events/{eventSlug}', [EventController::class, 'show']);

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/organizers/{organizerSlug}/events/{eventSlug}/registration', [RegistrationController::class, 'store']);
    Route::get('/registrations', [RegistrationController::class, 'index']);
});

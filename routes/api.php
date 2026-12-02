<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiEventController;
use App\Http\Controllers\Api\ApiRegistrationController;
use App\Http\Controllers\Api\ApiTicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/events', [ApiEventController::class, 'events']);
    Route::get('/organizers/{organizer}/events/{event}', [ApiEventController::class, 'event']);

    Route::post('/login', [ApiAuthController::class, 'login']);
    Route::post('/logout', [ApiAuthController::class, 'logout']);

    Route::post('/organizers/{organizer}/events/{event}/registration', [ApiRegistrationController::class, 'register']);
    Route::get('/registrations', [ApiRegistrationController::class, 'registrations']);

    Route::delete('/organizers/{organizer}/events/{event}/tickets/{ticket}', [ApiTicketController::class, 'destroy']);
});
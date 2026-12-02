<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

// the "api" prefix is added automatically by Laravel -> /api/v1/...
Route::prefix('v1')->group(function () {
    Route::get('/events', [ApiController::class, 'events']);
    Route::get('/organizers/{organizer}/events/{event}', [ApiController::class, 'event']);

    Route::post('/login', [ApiController::class, 'login']);
    Route::post('/logout', [ApiController::class, 'logout']);

    Route::post('/organizers/{organizer}/events/{event}/registration', [ApiController::class, 'register']);
    Route::get('/registrations', [ApiController::class, 'registrations']);
});

<?php

use App\Http\Controllers\Api\SpaceFlight\BookingFlightController;
use Illuminate\Support\Facades\Route;

Route::controller(BookingFlightController::class)
    ->middleware('auth:api')
    ->group(function () {
        Route::post('/space-flights', 'createSpaceMission');
        Route::get('/space-flights', 'showSpaceMission');
        Route::post('/book-flight', 'bookingSpaceMission');
    });
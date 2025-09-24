<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('/registration', 'register')->name('registration');
    Route::post('/authorization', 'login')->name('authorization');
    Route::get('/logout', 'logout')
        ->middleware('auth:api')
        ->name('logout');
});

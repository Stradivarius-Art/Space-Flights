<?php

use App\Http\Controllers\Api\LunarMission\LunarMissionController;
use Illuminate\Support\Facades\Route;

Route::controller(LunarMissionController::class)
    ->middleware('auth:api')
    ->group(function () {
        Route::get('/flight', 'show');
        Route::post('/lunar-missions', 'store');
        Route::patch('/lunar-missions/{lunarMission}', 'update');
        Route::delete('/lunar-missions/{lunarMission}', 'delete');
    });
<?php

use App\Http\Controllers\Api\Search\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/search', [SearchController::class, 'search'])
    ->middleware('auth:api')
    ->name('search');
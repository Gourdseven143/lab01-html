<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {

        // Public authentication endpoint with rate limiting.
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login');

        // Protected authentication endpoints.
        Route::middleware('auth:sanctum')->group(function () {

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

            Route::get('/user', [AuthController::class, 'user'])
                ->name('user');
        });

        // Public event API.
        Route::get('/events', [EventController::class, 'index'])
            ->name('events.index');

        Route::get('/events/{event}', [EventController::class, 'show'])
            ->name('events.show');
    });
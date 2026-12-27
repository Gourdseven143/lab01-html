<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;

// Event CRUD routes
Route::get('/', [EventController::class, 'index'])
    ->name('events.index');

Route::resource('events', EventController::class)
    ->except(['index']);

// Registration route
Route::post('/registrations', [RegistrationController::class, 'store'])
    ->name('registrations.store');

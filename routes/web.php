<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventAvailabilityController;
use App\Http\Controllers\RegistrationController;

// Redirect the homepage to the events listing.
Route::redirect('/', '/events');

// Vue Event Explorer page.
Route::view('/explorer', 'explorer')
    ->name('events.explorer');

// Events JSON API for Vue Explorer.
Route::get('/api/events', [
    \App\Http\Controllers\EventApiController::class,
    'index',
])->name('api.events.index');

// Event availability JSON API.
Route::get('/api/events/{event}/availability', [
    EventAvailabilityController::class,
    'show',
])->name('api.events.availability');

// Display the events listing.
Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

// Event CRUD routes except index.
Route::resource('events', EventController::class)
    ->except(['index']);

// Registration route.
Route::post('/registrations', [RegistrationController::class, 'store'])
    ->name('registrations.store');
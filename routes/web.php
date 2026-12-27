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

// Public event listing.
Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

// Protected event management routes.
Route::middleware('auth')->group(function () {

    // Keep /events/create before /events/{event}.
    Route::get('/events/create', [EventController::class, 'create'])
        ->name('events.create');

    Route::post('/events', [EventController::class, 'store'])
        ->name('events.store');

    Route::get('/events/{event}/edit', [EventController::class, 'edit'])
        ->name('events.edit');

    Route::put('/events/{event}', [EventController::class, 'update'])
        ->name('events.update');

    Route::patch('/events/{event}', [EventController::class, 'update']);

    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy');

    // Registration requires authentication.
    Route::post('/registrations', [RegistrationController::class, 'store'])
        ->name('registrations.store');
});

// Public event details.
// Keep this dynamic route after /events/create.
Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');
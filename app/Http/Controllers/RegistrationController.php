<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    /**
     * Store a registration using a database transaction.
     */
    public function store(StoreRegistrationRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {

            // Lock the event row to prevent concurrent overbooking.
            $event = Event::whereKey($data['event_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Check capacity inside the transaction.
            $registrationCount = $event->registrations()->count();

            if ($registrationCount >= $event->capacity) {
                throw ValidationException::withMessages([
                    'event_id' => 'Sorry, this event is fully booked.',
                ]);
            }

            // Check duplicate registration inside the transaction.
            $alreadyRegistered = $event->registrations()
                ->where('email', $data['email'])
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'email' => 'You have already registered for this event.',
                ]);
            }

            // Save registration to the database.
            $event->registrations()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'attendance_mode' => $data['attendance_mode'],
            ]);
        });

        // Return JSON for Vue Fetch API requests.
        if ($request->expectsJson()) {
            $event = Event::withCount('registrations')
                ->findOrFail($data['event_id']);

            $remaining = max(
                $event->capacity - $event->registrations_count,
                0
            );

            return response()->json([
                'message' => 'Registration submitted successfully.',
                'event' => [
                    'id' => $event->id,
                    'capacity' => $event->capacity,
                    'registrations_count' => $event->registrations_count,
                    'remaining' => $remaining,
                    'is_available' => $remaining > 0,
                ],
            ], 201);
        }

        // Preserve the original browser form behaviour.
        return redirect()
            ->route('events.show', $data['event_id'])
            ->with('success', 'Registration submitted successfully.');
    }
}
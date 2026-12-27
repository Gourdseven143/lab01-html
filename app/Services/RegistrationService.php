<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Register the authenticated student for an event.
     */
    public function register(array $data, User $user): Event
    {
        $eventId = DB::transaction(function () use ($data, $user) {

            // Lock the event row to prevent concurrent overbooking.
            $event = Event::whereKey($data['event_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Check event capacity.
            $registrationCount = $event->registrations()->count();

            if ($registrationCount >= $event->capacity) {
                throw ValidationException::withMessages([
                    'event_id' => 'Sorry, this event is fully booked.',
                ]);
            }

            // Check whether this student has already registered.
            $alreadyRegistered = $event->registrations()
                ->where('user_id', $user->id)
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'event_id' => 'You have already registered for this event.',
                ]);
            }

            // Create registration using authenticated account details.
            $event->registrations()->create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'attendance_mode' => $data['attendance_mode'],
            ]);

            return $event->id;
        });

        // Return updated event with registration count.
        return Event::withCount('registrations')
            ->findOrFail($eventId);
    }
}
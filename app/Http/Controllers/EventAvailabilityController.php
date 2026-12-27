<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\JsonResponse;

class EventAvailabilityController extends Controller
{
    /**
     * Return the current availability of an event.
     */
    public function show(Event $event): JsonResponse
    {
        $registrationsCount = $event->registrations()->count();

        $remaining = max(
            0,
            $event->capacity - $registrationsCount
        );

        return response()->json([
            'event_id' => $event->id,
            'event_title' => $event->title,
            'capacity' => $event->capacity,
            'registrations_count' => $registrationsCount,
            'remaining' => $remaining,
            'is_available' => $remaining > 0,
            'is_full' => $remaining === 0,
        ]);
    }
}
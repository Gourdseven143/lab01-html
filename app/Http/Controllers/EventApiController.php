<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    /**
     * Return a paginated list of events as JSON.
     */
    public function index(Request $request)
    {
        $query = Event::query()->withCount('registrations');

        // Filter by event status.
        $allowedStatuses = [
            'upcoming',
            'ongoing',
            'completed',
            'cancelled',
        ];

        if (in_array($request->input('status'), $allowedStatuses, true)) {
            $query->where('status', $request->input('status'));
        }

        // Filter by category.
        $allowedCategories = [
            'Academic',
            'Workshop',
            'Sports',
            'Social',
            'Cultural',
        ];

        if (in_array($request->input('category'), $allowedCategories, true)) {
            $query->where('category', $request->input('category'));
        }

        // Filter by registration availability.
        if ($request->input('availability') === 'available') {
            $query->whereRaw(
                '(SELECT COUNT(*) FROM registrations
                WHERE registrations.event_id = events.id) < events.capacity'
            );
        } elseif ($request->input('availability') === 'full') {
            $query->whereRaw(
                '(SELECT COUNT(*) FROM registrations
                WHERE registrations.event_id = events.id) >= events.capacity'
            );
        }

        // Search by event title or venue.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Paginate the results.
        $events = $query
            ->orderBy('starts_at', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Transform each event into a JSON-friendly structure.
        $events->through(function (Event $event) {
            $remaining = max(
                $event->capacity - $event->registrations_count,
                0
            );

            return [
                'id' => $event->id,
                'title' => $event->title,
                'description' => $event->description,
                'starts_at' => $event->starts_at?->toIso8601String(),
                'venue' => $event->venue,
                'capacity' => $event->capacity,
                'status' => $event->status,
                'category' => $event->category,
                'registrations_count' => $event->registrations_count,
                'remaining' => $remaining,
                'is_available' => $remaining > 0,
            ];
        });

        return response()->json($events);
    }
}
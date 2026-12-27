<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    /**
     * Return a paginated list of events.
     */
    public function index(Request $request)
    {
        // Validate and allow only supported query parameters.
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],

            'status' => [
                'sometimes',
                'nullable',
                Rule::in([
                    'upcoming',
                    'ongoing',
                    'completed',
                    'cancelled',
                ]),
            ],

            'category' => [
                'sometimes',
                'nullable',
                Rule::in([
                    'Academic',
                    'Workshop',
                    'Sports',
                    'Social',
                    'Cultural',
                ]),
            ],

            'availability' => [
                'sometimes',
                'nullable',
                Rule::in(['available', 'full']),
            ],

            'sort' => [
                'sometimes',
                'nullable',
                Rule::in([
                    'starts_at',
                    'title',
                    'created_at',
                    'capacity',
                ]),
            ],

            'direction' => [
                'sometimes',
                'nullable',
                Rule::in(['asc', 'desc']),
            ],

            'per_page' => [
                'sometimes',
                'integer',
                'min:1',
                'max:50',
            ],

            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],
        ]);

        $query = Event::query()->withCount('registrations');

        // Filter by status.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by category.
        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        // Filter by registration availability.
        if (($filters['availability'] ?? null) === 'available') {
            $query->whereRaw(
                '(SELECT COUNT(*) FROM registrations
                WHERE registrations.event_id = events.id) < events.capacity'
            );
        } elseif (($filters['availability'] ?? null) === 'full') {
            $query->whereRaw(
                '(SELECT COUNT(*) FROM registrations
                WHERE registrations.event_id = events.id) >= events.capacity'
            );
        }

        // Search by title or venue.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Sorting uses an allowlist to prevent unsupported fields.
        $allowedSorts = [
            'starts_at',
            'title',
            'created_at',
            'capacity',
        ];

        $sort = $filters['sort'] ?? 'starts_at';
        $direction = $filters['direction'] ?? 'asc';

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'starts_at';
        }

        $query->orderBy($sort, $direction);

        // Paginate the results.
        $events = $query
            ->paginate($filters['per_page'] ?? 10)
            ->withQueryString();

        return EventResource::collection($events);
    }

    /**
     * Return one event.
     */
    public function show(Event $event)
    {
        $event->loadCount('registrations');

        return new EventResource($event);
    }
}
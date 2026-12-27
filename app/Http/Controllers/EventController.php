<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a paginated list of events.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Event::class);

        $query = Event::query();

        $allowedStatuses = [
            'upcoming',
            'ongoing',
            'completed',
            'cancelled',
        ];

        if (in_array($request->input('status'), $allowedStatuses, true)) {
            $query->where('status', $request->input('status'));
        }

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

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        $events = $query
            ->withCount('registrations')
            ->orderBy('starts_at', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $this->authorize('create', Event::class);

        return view('events.create');
    }

    /**
     * Store a newly created event.
     */
    public function store(StoreEventRequest $request)
    {
        $this->authorize('create', Event::class);

        $request->user()->events()->create($request->validated());

        return redirect()
            ->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $this->authorize('view', $event);

        $event->load('registrations');

        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified event.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validated();

        $registrationCount = $event->registrations()->count();

        if ($validated['capacity'] < $registrationCount) {
            return back()
                ->withErrors([
                    'capacity' => "Capacity cannot be less than the current number of registrations ({$registrationCount}).",
                ])
                ->withInput();
        }

        $event->update($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Delete the specified event.
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
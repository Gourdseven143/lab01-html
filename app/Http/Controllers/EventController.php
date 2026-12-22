<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    /**
     * Display all events.
     */
    public function index()
    {
        $events = [
            [
                'id' => 1,
                'name' => 'Web Development Workshop',
                'description' => 'Learn the fundamentals of modern web development.',
                'date' => '2027-01-15',
                'location' => 'Computer Science Faculty',
            ],
            [
                'id' => 2,
                'name' => 'AI Technology Seminar',
                'description' => 'Explore current developments in Artificial Intelligence.',
                'date' => '2027-01-20',
                'location' => 'Main Lecture Hall',
            ],
            [
                'id' => 3,
                'name' => 'Software Engineering Exhibition',
                'description' => 'Discover software projects developed by students.',
                'date' => '2027-01-25',
                'location' => 'Engineering Building',
            ],
        ];

        return view('events.index', compact('events'));
    }

    /**
     * Display a specific event.
     */
    public function show($event)
    {
        $events = [
            1 => [
                'id' => 1,
                'name' => 'Web Development Workshop',
                'description' => 'Learn the fundamentals of modern web development.',
                'date' => '2027-01-15',
                'location' => 'Computer Science Faculty',
            ],
            2 => [
                'id' => 2,
                'name' => 'AI Technology Seminar',
                'description' => 'Explore current developments in Artificial Intelligence.',
                'date' => '2027-01-20',
                'location' => 'Main Lecture Hall',
            ],
            3 => [
                'id' => 3,
                'name' => 'Software Engineering Exhibition',
                'description' => 'Discover software projects developed by students.',
                'date' => '2027-01-25',
                'location' => 'Engineering Building',
            ],
        ];

        if (!isset($events[$event])) {
            abort(404);
        }

        return view('events.show', [
            'event' => $events[$event],
        ]);
    }
}

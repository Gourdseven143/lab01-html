@extends('layouts.app')

@section('title', 'All Events - Campus Events Portal')

@section('content')

<div class="container">

    <h2>Upcoming Campus Events</h2>

    <p>Explore upcoming activities and events on campus.</p>

    @foreach ($events as $event)

        <div class="event-card">

            <h3>{{ $event['name'] }}</h3>

            <p>{{ $event['description'] }}</p>

            <p>
                <strong>Date:</strong>
                {{ $event['date'] }}
            </p>

            <p>
                <strong>Location:</strong>
                {{ $event['location'] }}
            </p>

            <a
                href="{{ route('events.show', $event['id']) }}"
                class="button"
            >
                View Details
            </a>

        </div>

    @endforeach

</div>

@endsection

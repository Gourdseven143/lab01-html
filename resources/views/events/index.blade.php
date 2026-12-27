@extends('layouts.app')

@section('title', 'All Events - Campus Events Portal')

@section('content')

<div class="container">

    <h2>Campus Events</h2>

    <p>Explore and manage campus activities and events.</p>

    {{-- Success message --}}
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and filter --}}
    <form action="{{ route('events.index') }}" method="GET">

        <div class="form-group">
            <label for="search">Search Events:</label>

            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by title or venue"
            >
        </div>

        <div class="form-group">
            <label for="status">Filter by Status:</label>

            <select id="status" name="status">
                <option value="">All Statuses</option>

                @foreach (['upcoming', 'ongoing', 'completed', 'cancelled'] as $status)
                    <option
                        value="{{ $status }}"
                        {{ request('status') === $status ? 'selected' : '' }}
                    >
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="button">
            Search / Filter
        </button>

        <a href="{{ route('events.index') }}" class="button">
            Clear
        </a>

    </form>

    <br>

    <a href="{{ route('events.create') }}" class="button">
        Create New Event
    </a>

    <hr>

    {{-- Event list --}}
    @forelse ($events as $event)

        <div class="event-card">

            <h3>{{ $event->title }}</h3>

            <p>{{ $event->description }}</p>

            <p>
                <strong>Date:</strong>
                {{ $event->starts_at->format('d M Y, h:i A') }}
            </p>

            <p>
                <strong>Venue:</strong>
                {{ $event->venue }}
            </p>

            <p>
                <strong>Capacity:</strong>
                {{ $event->registrations_count }} / {{ $event->capacity }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ ucfirst($event->status) }}
            </p>

            <a
                href="{{ route('events.show', $event) }}"
                class="button"
            >
                View Details
            </a>

            <a
                href="{{ route('events.edit', $event) }}"
                class="button"
            >
                Edit
            </a>

            <form
                action="{{ route('events.destroy', $event) }}"
                method="POST"
                style="display:inline;"
                onsubmit="return confirm('Are you sure you want to delete this event?');"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="button">
                    Delete
                </button>
            </form>

        </div>

    @empty

        <p>No events found.</p>

    @endforelse

    {{-- Pagination --}}
    <div class="pagination">
        {{ $events->links() }}
    </div>

</div>

@endsection
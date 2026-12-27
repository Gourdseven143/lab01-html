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
    <form
        action="{{ route('events.index') }}"
        method="GET"
        data-event-filter-form
    >

        <div class="form-group">
            <label for="search">Search Events:</label>

            <input
                type="search"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by title or venue"
                data-filter-search
            >
        </div>

        <div class="form-group">
            <label for="status">Filter by Status:</label>

            <select id="status" name="status" data-filter-status>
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

        <div class="form-group">
            <label for="category">Filter by Category:</label>

            <select id="category" name="category" data-filter-category>
                <option value="">All Categories</option>

                @foreach (['Academic', 'Workshop', 'Sports', 'Social', 'Cultural'] as $category)
                    <option
                        value="{{ $category }}"
                        {{ request('category') === $category ? 'selected' : '' }}
                    >
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="availability">Filter by Availability:</label>

            <select
                id="availability"
                name="availability"
                data-filter-availability
            >
                <option value="">All Events</option>

                <option
                    value="available"
                    {{ request('availability') === 'available' ? 'selected' : '' }}
                >
                    Available (Has Remaining Seats)
                </option>

                <option
                    value="full"
                    {{ request('availability') === 'full' ? 'selected' : '' }}
                >
                    Fully Booked
                </option>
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

    {{-- Event Availability Checker --}}
    <section aria-labelledby="availability-heading">

        <h3 id="availability-heading">
            Check Event Availability
        </h3>

        <p>
            Select an event to check its current remaining seats.
        </p>

        <div class="form-group">

            <label for="availability-event">
                Select Event:
            </label>

            <select
                id="availability-event"
                data-availability-select
            >
                <option value="">
                    Select an event
                </option>

                @foreach ($events as $event)
                    <option
                        value="{{ $event->id }}"
                        data-availability-url="{{ route('api.events.availability', $event) }}"
                    >
                        {{ $event->title }}
                    </option>
                @endforeach

            </select>

        </div>

        <p
            data-availability-result
            role="status"
            aria-live="polite"
            data-state="empty"
        >
            Select an event to check availability.
        </p>

    </section>

    <hr>

    {{-- Filter result information --}}
    <p
        data-filter-result-count
        aria-live="polite"
        role="status"
    >
        Showing {{ $events->count() }} events on this page.
    </p>

    {{-- Event list --}}
    <div data-event-list>

        @forelse ($events as $event)

            <div
                class="event-card"
                data-event-card
                data-title="{{ $event->title }}"
                data-venue="{{ $event->venue }}"
                data-status="{{ $event->status }}"
                data-category="{{ $event->category }}"
                data-available="{{ $event->registrations_count < $event->capacity ? 'true' : 'false' }}"
            >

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
                    <strong>Category:</strong>
                    {{ $event->category }}
                </p>

                <p>
                    <strong>Capacity:</strong>
                    {{ $event->registrations_count }} / {{ $event->capacity }}
                </p>

                <p>
                    <strong>Availability:</strong>

                    @if ($event->registrations_count < $event->capacity)
                        <span>Available</span>
                    @else
                        <span>Fully Booked</span>
                    @endif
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
                    data-confirm-delete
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

        {{-- JavaScript-only empty result message --}}
        <p data-filter-empty hidden>
            No events match your current filters.
        </p>

    </div>

    {{-- Pagination --}}
    <div class="pagination">
        {{ $events->links() }}
    </div>

</div>

@endsection
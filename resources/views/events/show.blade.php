@extends('layouts.app')

@section('title', $event->title . ' - Campus Events Portal')

@section('content')

<div class="container">

    {{-- Success message --}}
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation error summary --}}
    @if ($errors->any())
        <div
            class="error"
            role="alert"
            tabindex="-1"
            data-error-summary
        >
            <h3>Registration Failed</h3>

            <p>Please correct the following errors:</p>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>{{ $event->title }}</h2>

    <p>{{ $event->description }}</p>

    <div class="event-card">

        <p><strong>Event ID:</strong> {{ $event->id }}</p>

        <p>
            <strong>Date:</strong>
            {{ $event->starts_at->format('d M Y, h:i A') }}
        </p>

        <p><strong>Venue:</strong> {{ $event->venue }}</p>

        <p><strong>Category:</strong> {{ $event->category }}</p>

        <p>
            <strong>Registration:</strong>
            {{ $event->registrations->count() }} / {{ $event->capacity }}
        </p>

        <p><strong>Status:</strong> {{ ucfirst($event->status) }}</p>

        <p>
            <strong>Availability:</strong>

            @if ($event->registrations->count() < $event->capacity)
                Available
            @else
                Fully Booked
            @endif
        </p>

    </div>

    {{-- Organizer actions --}}
    <h3>Organizer Actions</h3>

    <a href="{{ route('events.edit', $event) }}" class="button">
        Edit Event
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
            Delete Event
        </button>
    </form>

    <hr>

    <h3>Register for this Event</h3>

    @if ($event->registrations->count() >= $event->capacity)

        <p class="error">
            Sorry, this event is fully booked.
        </p>

    @else

        <form
            action="{{ route('registrations.store') }}"
            method="POST"
            data-registration-form
        >

            @csrf

            <input
                type="hidden"
                name="event_id"
                value="{{ $event->id }}"
            >

            {{-- Full Name --}}
            <div class="form-group">

                <label for="name">Full Name:</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    maxlength="100"
                    required
                    autocomplete="name"
                    data-character-input
                    aria-describedby="name-count name-hint"
                >

                <p
                    id="name-count"
                    aria-live="polite"
                    data-character-count
                >
                    {{ mb_strlen(old('name', '')) }} / 100 characters
                </p>

                <p id="name-hint" data-input-hint>
                    Please enter your full name.
                </p>

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Email Address --}}
            <div class="form-group">

                <label for="email">Email Address:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="255"
                    required
                    autocomplete="email"
                    aria-describedby="email-hint"
                    data-email-input
                >

                <p id="email-hint" data-input-hint>
                    Please enter a valid email address.
                </p>

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Attendance Mode --}}
            <div class="form-group">

                <label for="attendance_mode">
                    Attendance Mode:
                </label>

                <select
                    id="attendance_mode"
                    name="attendance_mode"
                    required
                    data-attendance-mode
                >
                    <option value="">Select attendance mode</option>

                    <option
                        value="physical"
                        {{ old('attendance_mode') === 'physical' ? 'selected' : '' }}
                    >
                        Physical
                    </option>

                    <option
                        value="online"
                        {{ old('attendance_mode') === 'online' ? 'selected' : '' }}
                    >
                        Online
                    </option>

                </select>

                @error('attendance_mode')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Conditional attendance information --}}
            <div
                class="form-group"
                data-attendance-details
                aria-live="polite"
                hidden
            >

                <div data-attendance-physical hidden>
                    <p>
                        <strong>Physical Attendance:</strong>
                        Please arrive at the event venue before the
                        scheduled starting time.
                    </p>

                    <p>
                        <strong>Venue:</strong>
                        {{ $event->venue }}
                    </p>
                </div>

                <div data-attendance-online hidden>
                    <p>
                        <strong>Online Attendance:</strong>
                        Online meeting instructions will be provided
                        by the event organizer.
                    </p>
                </div>

            </div>

            {{-- Terms and Conditions --}}
            <div class="form-group">

                <label>
                    <input
                        type="checkbox"
                        name="terms"
                        value="1"
                        {{ old('terms') ? 'checked' : '' }}
                        required
                    >

                    I accept the terms and conditions.
                </label>

                @error('terms')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <button type="submit" class="button">
                Submit Registration
            </button>

        </form>

    @endif

    <br>

    <a href="{{ route('events.index') }}" class="button">
        Back to Events
    </a>

</div>

@endsection
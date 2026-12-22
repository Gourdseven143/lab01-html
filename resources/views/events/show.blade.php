@extends('layouts.app')

@section('title', $event['name'] . ' - Campus Events Portal')

@section('content')

<div class="container">

    <h2>{{ $event['name'] }}</h2>

    <p>{{ $event['description'] }}</p>

    <div class="event-card">
        <p><strong>Event ID:</strong> {{ $event['id'] }}</p>
        <p><strong>Date:</strong> {{ $event['date'] }}</p>
        <p><strong>Location:</strong> {{ $event['location'] }}</p>
    </div>

    <h3>Register for this Event</h3>

    <form action="{{ route('registrations.store') }}" method="POST">

        @csrf

        <input
            type="hidden"
            name="event_id"
            value="{{ $event['id'] }}"
        >

        <div class="form-group">
            <label for="name">Full Name:</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="attendance_mode">Attendance Mode:</label>

            <select
                id="attendance_mode"
                name="attendance_mode"
                required
            >
                <option value="">Select attendance mode</option>

                <option
                    value="physical"
                    {{ old('attendance_mode') == 'physical' ? 'selected' : '' }}
                >
                    Physical
                </option>

                <option
                    value="online"
                    {{ old('attendance_mode') == 'online' ? 'selected' : '' }}
                >
                    Online
                </option>
            </select>

            @error('attendance_mode')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>
                <input
                    type="checkbox"
                    name="terms"
                    value="1"
                    {{ old('terms') ? 'checked' : '' }}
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

    <br>

    <a href="{{ route('events.index') }}" class="button">
        Back to Events
    </a>

</div>

@endsection

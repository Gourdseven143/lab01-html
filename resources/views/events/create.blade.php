@extends('layouts.app')

@section('title', 'Create Event - Campus Events Portal')

@section('content')

<div class="container">

    <h2>Create New Event</h2>

    <p>Enter the details below to create a campus event.</p>

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Event Title:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                maxlength="150"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
            >{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="starts_at">Start Date and Time:</label>
            <input
                type="datetime-local"
                id="starts_at"
                name="starts_at"
                value="{{ old('starts_at') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="venue">Venue:</label>
            <input
                type="text"
                id="venue"
                name="venue"
                value="{{ old('venue') }}"
                maxlength="150"
                required
            >
        </div>

        <div class="form-group">
            <label for="capacity">Capacity:</label>
            <input
                type="number"
                id="capacity"
                name="capacity"
                value="{{ old('capacity') }}"
                min="1"
                required
            >
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="">Select Status</option>

                @foreach (['upcoming', 'ongoing', 'completed', 'cancelled'] as $status)
                    <option
                        value="{{ $status }}"
                        {{ old('status') === $status ? 'selected' : '' }}
                    >
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="button">
            Create Event
        </button>

        <a href="{{ route('events.index') }}" class="button">
            Cancel
        </a>

    </form>

</div>

@endsection
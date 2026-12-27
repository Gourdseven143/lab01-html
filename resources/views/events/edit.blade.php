@extends('layouts.app')

@section('title', 'Edit Event - Campus Events Portal')

@section('content')

<div class="container">

    <h2>Edit Event</h2>

    <p>Update the details of this campus event.</p>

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

    <form action="{{ route('events.update', $event) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Event Title:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $event->title) }}"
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
            >{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="starts_at">Start Date and Time:</label>
            <input
                type="datetime-local"
                id="starts_at"
                name="starts_at"
                value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="venue">Venue:</label>
            <input
                type="text"
                id="venue"
                name="venue"
                value="{{ old('venue', $event->venue) }}"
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
                value="{{ old('capacity', $event->capacity) }}"
                min="1"
                required
            >
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                @foreach (['upcoming', 'ongoing', 'completed', 'cancelled'] as $status)
                    <option
                        value="{{ $status }}"
                        {{ old('status', $event->status) === $status ? 'selected' : '' }}
                    >
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="category">Category:</label>

            <select id="category" name="category" required>
                @foreach (['Academic', 'Workshop', 'Sports', 'Social', 'Cultural'] as $category)
                    <option
                        value="{{ $category }}"
                        {{ old('category', $event->category) === $category ? 'selected' : '' }}
                    >
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            @error('category')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="button">
            Update Event
        </button>

        <a href="{{ route('events.show', $event) }}" class="button">
            Cancel
        </a>

    </form>

</div>

@endsection
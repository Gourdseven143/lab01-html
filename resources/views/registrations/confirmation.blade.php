@extends('layouts.app')

@section('title', 'Registration Confirmation')

@section('content')

<div class="container">

    <h2>Registration Successful!</h2>

    <p>Thank you for registering. Your registration details are shown below.</p>

    <div class="event-card">

        <p>
            <strong>Full Name:</strong>
            {{ $registration['name'] }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $registration['email'] }}
        </p>

        <p>
            <strong>Event ID:</strong>
            {{ $registration['event_id'] }}
        </p>

        <p>
            <strong>Attendance Mode:</strong>
            {{ ucfirst($registration['attendance_mode']) }}
        </p>

        <p>
            <strong>Terms Accepted:</strong>
            Yes
        </p>

    </div>

    <a href="{{ route('events.index') }}" class="button">
        Back to Events
    </a>

</div>

@endsection

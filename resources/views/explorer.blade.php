@extends('layouts.app')

@section('title', 'Event Explorer - Campus Events Portal')

@section('content')
    <div
        id="event-explorer"
        data-api-base-url="{{ url('/api') }}"
        data-csrf-token="{{ csrf_token() }}"
    >
        <p>Loading Campus Events Explorer...</p>
    </div>
@endsection
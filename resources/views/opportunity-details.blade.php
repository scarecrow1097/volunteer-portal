@extends('layouts.main')

@section('content')
    <h1>{{ $opportunity['title'] }}</h1>

    <p>Category: {{ $opportunity['category'] }}</p>
    <p>Location: {{ $opportunity['location'] }}</p>
    <p>{{ $opportunity['description'] }}</p>
    <p>Available seats: {{ $opportunity['available_seats'] }}</p>

    @if ($opportunity['available_seats'] == 0)
        <p>Fully Booked</p>
    @endif

    <a href="{{ route('opportunities.register.create', ['id' => $opportunity['id']]) }}" class="btn btn-success">
        Register
    </a>

    <a href="/opportunities">Back to opportunities</a>
@endsection
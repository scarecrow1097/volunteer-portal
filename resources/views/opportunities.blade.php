@extends('layouts.main')

@section('content')
    <h1>Volunteering Opportunities</h1>

    @forelse ($opportunities as $opportunity)
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="card-title">
                    {{ $opportunity['title'] }}
                </h2>

                <p>
                    <strong>Category:</strong>
                    {{ $opportunity['category'] }}
                </p>

                <p>
                    <strong>Location:</strong>
                    {{ $opportunity['location'] }}
                </p>

                <p class="card-text">
                    {{ $opportunity['description'] }}
                </p>

                <a href="/opportunities/{{ $opportunity['id'] }}"
                   class="btn btn-primary">
                    View details
                </a>
            </div>
        </div>
    @empty
        <p>No volunteering opportunities are available.</p>
    @endforelse
@endsection
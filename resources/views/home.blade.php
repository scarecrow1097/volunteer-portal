@extends('layouts.main')

@section('content')
    <h1 style="color: #146c43;">
        Volunteer Opportunities Portal
    </h1>

    <p>Discover ways to help your community.</p>

    <p>Total opportunities: {{ $opportunityCount }}</p>

    <a href="/opportunities" class="btn btn-primary">
        Browse opportunities
    </a>

    <div class="mt-4">
        <button type="button" id="toggle-info" class="btn btn-secondary">
            Show / hide more information
        </button>

        <p id="extra-info" class="mt-3" hidden>
            Choose an opportunity that interests you and check its available
            seats. Every contribution helps our community.
        </p>
    </div>

    <script src="/js/home.js" defer></script>
@endsection
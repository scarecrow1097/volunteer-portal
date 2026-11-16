@extends('layouts.main')

@section('content')
    <h1>Volunteer Registration</h1>

    <form action="{{ route('opportunities.register.store', ['id' => $selectedId]) }}" method="POST">
        @csrf

        <x-input name="volunteer_name" label="Volunteer name" required />

        <x-input name="email" label="Email address" type="email" />

        <div class="mb-3">
            <label for="opportunity_id" class="form-label">
                Opportunity
            </label>

            <select name="opportunity_id" id="opportunity_id" class="form-select" required>
                @foreach ($opportunities as $opportunity)
                    <option value="{{ $opportunity['id'] }}" @selected($selectedId == $opportunity['id'])>
                        {{ $opportunity['title'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">
                Additional notes (optional)
            </label>

            <textarea name="notes" id="notes" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Submit registration
        </button>
    </form>
@endsection
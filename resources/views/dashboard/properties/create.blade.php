@extends('layouts.dashboard')

@section('title', 'Add property')

@section('content')
    <div class="dash__head">
        <div>
            <h1>Add a property</h1>
            <p class="muted">Create a new listing for the marketplace.</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="btn btn--ghost">← Back</a>
    </div>

    @include('dashboard.properties._form', [
        'action' => route('dashboard.properties.store'),
        'method' => 'POST',
        'data' => null,
        'submitLabel' => 'Publish property',
    ])
@endsection

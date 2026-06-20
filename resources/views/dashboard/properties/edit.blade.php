@extends('layouts.dashboard')

@section('title', 'Edit property')

@section('content')
    <div class="dash__head">
        <div>
            <h1>Edit property</h1>
            <p class="muted">Updating “{{ $property->title }}”.</p>
        </div>
        <a href="{{ route('dashboard.index') }}" class="btn btn--ghost">← Back</a>
    </div>

    @include('dashboard.properties._form', [
        'action' => route('dashboard.properties.update', $property),
        'method' => 'PUT',
        'data' => $data,
        'submitLabel' => 'Save changes',
    ])
@endsection

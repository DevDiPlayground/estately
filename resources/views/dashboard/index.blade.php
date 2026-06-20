@extends('layouts.dashboard')

@section('title', 'Properties')

@section('content')
    <div class="dash__head">
        <div>
            <h1>Properties</h1>
            <p class="muted">Manage your listings — create, edit and remove properties.</p>
        </div>
        <a href="{{ route('dashboard.properties.create') }}" class="btn btn--primary">+ Add property</a>
    </div>

    <div class="metrics">
        <div class="metric">
            <div class="metric__num">{{ $totalProperties }}</div>
            <div class="metric__label">Total properties</div>
        </div>
        <div class="metric">
            <div class="metric__num">{{ $totalInquiries }}</div>
            <div class="metric__label">Inquiries received</div>
        </div>
        <div class="metric">
            <div class="metric__num">{{ $properties->total() }}</div>
            <div class="metric__label">Listed on page</div>
        </div>
    </div>

    @if ($properties->isEmpty())
        <div class="panel empty">
            <h3>No properties yet</h3>
            <p>Get started by adding your first listing.</p>
            <a href="{{ route('dashboard.properties.create') }}" class="btn btn--primary" style="margin-top:1rem">+ Add property</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Location</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($properties as $property)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.75rem">
                                    <img class="thumb" src="{{ $property->image_url }}" alt="">
                                    <div>
                                        <strong>{{ $property->title }}</strong>
                                        <div class="muted" style="font-size:.82rem">{{ $property->bedrooms }} bd · {{ $property->bathrooms }} ba · {{ number_format($property->area) }} sqft</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $property->type->label() }}</td>
                            <td><span class="badge {{ $property->status->badgeClass() }}">{{ $property->status->label() }}</span></td>
                            <td>${{ number_format((float) $property->price) }}</td>
                            <td>{{ $property->city }}, {{ $property->state }}</td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('properties.show', $property) }}" class="btn btn--ghost btn--sm" target="_blank">View</a>
                                    <a href="{{ route('dashboard.properties.edit', $property) }}" class="btn btn--ghost btn--sm">Edit</a>
                                    <form action="{{ route('dashboard.properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Delete “{{ $property->title }}”?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $properties->links('partials.pagination') }}</div>
    @endif
@endsection

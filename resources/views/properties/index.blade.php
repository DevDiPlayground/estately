@extends('layouts.app')

@section('title', 'Browse homes — Estately')

@php
    $current = [
        'search' => $filter->value('search'),
        'type' => $filter->value('type')?->value,
        'status' => $filter->value('status')?->value,
        'city' => $filter->value('city'),
        'min_price' => $filter->value('min_price'),
        'max_price' => $filter->value('max_price'),
        'bedrooms' => $filter->value('bedrooms'),
        'sort' => $filter->value('sort'),
    ];
@endphp

@section('content')
    <section class="section section--tight">
        <div class="container">
            <span class="eyebrow">Listings</span>
            <h1 style="font-size:clamp(2rem,4vw,3rem);margin:.5rem 0 .25rem">Find your next home</h1>
            <p class="muted">{{ $properties->total() }} properties match your search.</p>

            <div class="listing-layout" style="margin-top:2rem">
                <aside>
                    <form class="filters" action="{{ route('properties.index') }}" method="GET">
                        <h3>Refine results</h3>

                        <div class="filter-group">
                            <label for="f-search">Keyword</label>
                            <input class="input" type="text" id="f-search" name="search" value="{{ $current['search'] }}" placeholder="City, address…">
                        </div>

                        <div class="filter-group">
                            <label for="f-status">Listing type</label>
                            <select class="select" id="f-status" name="status">
                                <option value="">Any</option>
                                @foreach (\App\Enums\ListingStatus::options() as $value => $label)
                                    <option value="{{ $value }}" @selected($current['status'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="f-type">Property type</label>
                            <select class="select" id="f-type" name="type">
                                <option value="">Any</option>
                                @foreach (\App\Enums\PropertyType::options() as $value => $label)
                                    <option value="{{ $value }}" @selected($current['type'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="f-city">City</label>
                            <select class="select" id="f-city" name="city">
                                <option value="">Any city</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city }}" @selected($current['city'] === $city)>{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label>Price range ($)</label>
                            <div style="display:flex;gap:.5rem">
                                <input class="input" type="number" name="min_price" min="0" value="{{ $current['min_price'] }}" placeholder="Min">
                                <input class="input" type="number" name="max_price" min="0" value="{{ $current['max_price'] }}" placeholder="Max">
                            </div>
                        </div>

                        <div class="filter-group">
                            <label for="f-beds">Bedrooms (min)</label>
                            <select class="select" id="f-beds" name="bedrooms">
                                <option value="">Any</option>
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" @selected((string) $current['bedrooms'] === (string) $i)>{{ $i }}+</option>
                                @endfor
                            </select>
                        </div>

                        <button type="submit" class="btn btn--primary btn--block">Apply filters</button>
                        <a href="{{ route('properties.index') }}" class="btn btn--ghost btn--block" style="margin-top:.6rem">Clear all</a>
                    </form>
                </aside>

                <div>
                    <div class="toolbar">
                        <span class="result-count">Showing {{ $properties->firstItem() ?? 0 }}–{{ $properties->lastItem() ?? 0 }} of {{ $properties->total() }}</span>
                        <form action="{{ route('properties.index') }}" method="GET" id="sortForm">
                            @foreach (array_filter($current, fn ($v, $k) => $k !== 'sort' && $v !== null && $v !== '', ARRAY_FILTER_USE_BOTH) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <select class="select" name="sort" onchange="document.getElementById('sortForm').submit()" style="width:auto">
                                <option value="">Newest first</option>
                                <option value="price_asc" @selected($current['sort'] === 'price_asc')>Price: low to high</option>
                                <option value="price_desc" @selected($current['sort'] === 'price_desc')>Price: high to low</option>
                                <option value="area_desc" @selected($current['sort'] === 'area_desc')>Largest area</option>
                            </select>
                        </form>
                    </div>

                    @if ($properties->isEmpty())
                        <div class="empty">
                            <h3>No properties found</h3>
                            <p>Try widening your filters or clearing the search.</p>
                            <a href="{{ route('properties.index') }}" class="btn btn--primary" style="margin-top:1rem">Reset filters</a>
                        </div>
                    @else
                        <div class="grid grid--2">
                            @foreach ($properties as $property)
                                @include('partials.property-card', ['property' => $property])
                            @endforeach
                        </div>

                        {{ $properties->links('partials.pagination') }}
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', $property->title . ' — Estately')

@php($isRent = $property->status === \App\Enums\ListingStatus::ForRent)

@section('content')
    <section class="section section--tight">
        <div class="container">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">Home</a> /
                <a href="{{ route('properties.index') }}">Listings</a> /
                <span>{{ $property->title }}</span>
            </nav>

            <div class="detail-hero">
                <div class="detail-hero__main">
                    <img src="{{ $property->image_url }}" alt="{{ $property->title }}">
                </div>
                <div class="detail-side">
                    <div class="mini"><img src="{{ $property->image_url }}&sat=-30" alt=""></div>
                    <div class="mini"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80" alt="Interior"></div>
                </div>
            </div>

            <div class="detail-body">
                <div>
                    <div class="tag-list" style="margin-bottom:1rem">
                        <span class="badge {{ $property->status->badgeClass() }}">{{ $property->status->label() }}</span>
                        <span class="pill">{{ $property->type->label() }}</span>
                        @if ($property->is_featured)
                            <span class="badge badge--featured">★ Featured</span>
                        @endif
                    </div>

                    <h1 style="font-size:clamp(1.8rem,3.5vw,2.6rem)">{{ $property->title }}</h1>
                    <p class="card__loc" style="margin-top:.6rem;font-size:1rem">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $property->address }}, {{ $property->city }}, {{ $property->state }}
                    </p>

                    <div class="spec-grid">
                        <div class="spec"><div class="spec__label">Bedrooms</div><div class="spec__value">{{ $property->bedrooms }}</div></div>
                        <div class="spec"><div class="spec__label">Bathrooms</div><div class="spec__value">{{ $property->bathrooms }}</div></div>
                        <div class="spec"><div class="spec__label">Living area</div><div class="spec__value">{{ number_format($property->area) }}<span style="font-size:.9rem"> sqft</span></div></div>
                        <div class="spec"><div class="spec__label">Year built</div><div class="spec__value">{{ $property->year_built ?? '—' }}</div></div>
                    </div>

                    <h2 style="font-family:var(--font-body);font-size:1.3rem;margin:2rem 0 .75rem">About this property</h2>
                    <div class="prose muted">
                        @foreach (preg_split('/\n+/', $property->description) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <h2 style="font-family:var(--font-body);font-size:1.3rem;margin:2rem 0 .75rem">Highlights</h2>
                    <ul class="feature-list">
                        <li>{{ $property->type->label() }} in {{ $property->city }}</li>
                        <li>{{ $property->bedrooms }} bedrooms · {{ $property->bathrooms }} bathrooms</li>
                        <li>{{ number_format($property->area) }} sqft of living space</li>
                        <li>{{ $property->status->label() }}</li>
                    </ul>
                </div>

                <aside>
                    <div class="contact-card">
                        <div class="price">${{ number_format((float) $property->price) }}@if($isRent)<span style="font-size:1rem;color:var(--ink-faint)"> / mo</span>@endif</div>
                        <p class="muted" style="margin:.25rem 0 1.25rem">Interested? Send a message and an agent will reach out.</p>

                        @if ($errors->any())
                            <div class="alert alert--error">Please review the highlighted fields below.</div>
                        @endif

                        <form action="{{ route('inquiries.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="property_id" value="{{ $property->id }}">

                            <div class="form-row">
                                <div>
                                    <label class="field-label" for="name">Full name</label>
                                    <input class="input" type="text" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div>
                                    <label class="field-label" for="email">Email</label>
                                    <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div>
                                    <label class="field-label" for="phone">Phone <span class="muted">(optional)</span></label>
                                    <input class="input" type="text" id="phone" name="phone" value="{{ old('phone') }}">
                                    @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div>
                                    <label class="field-label" for="message">Message</label>
                                    <textarea class="textarea" id="message" name="message" required>{{ old('message', "I'd like more information about {$property->title}.") }}</textarea>
                                    @error('message')<div class="field-error">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <button type="submit" class="btn btn--primary btn--block">Send inquiry</button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

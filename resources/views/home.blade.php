@extends('layouts.app')

@section('title', 'Estately — Find a place to love')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero__panel">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80" alt="Modern home exterior">
                <div class="hero__content">
                    <span class="eyebrow">Boutique real estate</span>
                    <h1>Find a place you’ll love to come home to.</h1>
                    <p>Hand-picked homes for sale and rent, with the design-led detail and honest guidance you deserve.</p>
                </div>
            </div>

            <form class="searchbar" action="{{ route('properties.index') }}" method="GET">
                <div class="field">
                    <label for="search">Location or keyword</label>
                    <input type="text" id="search" name="search" placeholder="City, address or title">
                </div>
                <div class="field">
                    <label for="status">I want to</label>
                    <select id="status" name="status">
                        <option value="">Buy or rent</option>
                        @foreach (\App\Enums\ListingStatus::options() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="type">Property type</label>
                    <select id="type" name="type">
                        <option value="">Any type</option>
                        @foreach (\App\Enums\PropertyType::options() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn--primary">Search</button>
            </form>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="stats">
                <div class="stat">
                    <div class="stat__num">{{ $totalListings }}+</div>
                    <div class="stat__label">Active listings</div>
                </div>
                <div class="stat">
                    <div class="stat__num">{{ $cities->count() }}</div>
                    <div class="stat__label">Cities covered</div>
                </div>
                <div class="stat">
                    <div class="stat__num">4.9★</div>
                    <div class="stat__label">Average client rating</div>
                </div>
                <div class="stat">
                    <div class="stat__num">48h</div>
                    <div class="stat__label">Avg. response time</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Curated for you</span>
                    <h2>Featured homes</h2>
                    <p>A rotating selection of standout properties our agents are excited about right now.</p>
                </div>
                <a href="{{ route('properties.index') }}" class="btn btn--ghost">View all listings</a>
            </div>

            @if ($featured->isEmpty())
                <div class="empty"><h3>No featured homes yet</h3><p>Check back soon — fresh listings are on the way.</p></div>
            @else
                <div class="grid grid--3">
                    @foreach ($featured as $property)
                        @include('partials.property-card', ['property' => $property])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section section--tight" id="how">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Simple by design</span>
                    <h2>How Estately works</h2>
                </div>
            </div>
            <div class="grid grid--3">
                <div class="stat">
                    <div class="stat__num">01</div>
                    <h3 style="font-family:var(--font-body);font-size:1.15rem;margin:.5rem 0">Discover</h3>
                    <p class="muted">Browse curated listings and filter by location, price, type and size.</p>
                </div>
                <div class="stat">
                    <div class="stat__num">02</div>
                    <h3 style="font-family:var(--font-body);font-size:1.15rem;margin:.5rem 0">Enquire</h3>
                    <p class="muted">Send a message to our agents straight from any property page.</p>
                </div>
                <div class="stat">
                    <div class="stat__num">03</div>
                    <h3 style="font-family:var(--font-body);font-size:1.15rem;margin:.5rem 0">Move in</h3>
                    <p class="muted">We handle the details so you can focus on settling into your new home.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

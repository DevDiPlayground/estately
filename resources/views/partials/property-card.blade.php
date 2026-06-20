@php($isRent = $property->status === \App\Enums\ListingStatus::ForRent)
<article class="card">
    <a href="{{ route('properties.show', $property) }}" class="card__media">
        <img src="{{ $property->image_url }}" alt="{{ $property->title }}" loading="lazy">
        <div class="card__badges">
            <span class="badge {{ $property->status->badgeClass() }}">{{ $property->status->label() }}</span>
            <span class="badge badge--type">{{ $property->type->label() }}</span>
        </div>
    </a>
    <div class="card__body">
        <div class="card__price">
            ${{ number_format((float) $property->price) }}@if($isRent)<span> / mo</span>@endif
        </div>
        <a href="{{ route('properties.show', $property) }}" class="card__title">{{ $property->title }}</a>
        <div class="card__loc">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            {{ $property->address }}, {{ $property->city }}, {{ $property->state }}
        </div>
        <div class="card__specs">
            <span>{{ $property->bedrooms }} bd</span>
            <span>{{ $property->bathrooms }} ba</span>
            <span>{{ number_format($property->area) }} sqft</span>
        </div>
    </div>
</article>

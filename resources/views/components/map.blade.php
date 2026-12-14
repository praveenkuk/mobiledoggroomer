@props(['groomers', 'label' => 'Map of groomers', 'tall' => false])
@php
    $points = collect($groomers)->filter(fn ($g) => $g->lat && $g->lng && $g->source !== 'self_registered')->map(fn ($g) => [
        'lat' => (float) $g->lat,
        'lng' => (float) $g->lng,
        'name' => $g->name,
        'rating' => $g->hasReliableRating() ? number_format($g->ratingValue(), 1) : null,
        'url' => $g->url(),
    ])->values();
@endphp
@if($points->isNotEmpty())
    <div data-map data-points="{{ $points->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}" class="map-box {{ $tall ? 'is-tall' : '' }}" role="region" aria-label="{{ $label }}"></div>
    <p class="mt-2 text-xs text-muted">Pins show each business's address on its Google listing, which may not be where a mobile groomer works from.</p>
@endif

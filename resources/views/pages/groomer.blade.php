@extends('layouts.app')
@php
    $rating = $g->hasReliableRating() ? $g->ratingValue() : null;
    $claimed = $g->status === 'claimed';
    $place = $g->town?->name ?? $g->county->name;
    $hours = $g->hoursRows();
    $services = $g->services_offered ?: [];
    $tel = $g->phone ? preg_replace('/[^\d+]/', '', $g->phone) : null;
@endphp
@section('title', "{$g->name}, mobile dog groomer in {$place}")
@section('description', $g->meta_description ?: "{$g->name} is a mobile dog groomer in {$place}, {$g->county->name}".($rating ? ", rated {$g->google_rating} from {$g->google_review_count} Google reviews.".($g->ratingAsOf() ? ' Rating as of '.$g->ratingAsOf()->format('M Y').'.' : '') : '.'))
@section('head')
@php
    // Built in a raw @php block: a literal @context inside a Blade echo is compiled as the @context directive and corrupts the JSON.
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $g->name,
        'url' => $g->url(),
        'telephone' => $g->phone,
        'address' => $g->formatted_address,
        'geo' => $g->lat ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $g->lat, 'longitude' => (float) $g->lng] : null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
<section class="bg-mist px-5 py-8 sm:px-8">
    <div class="mx-auto max-w-[1240px]">
        <nav aria-label="Breadcrumb" class="flex flex-wrap gap-x-2 text-sm font-bold text-leaf-dark">
            <a class="hover:underline" href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
            <a class="hover:underline" href="{{ route('counties.show', $g->county->slug) }}">{{ $g->county->name }}</a><span aria-hidden="true">/</span>
            @if($g->town)<a class="hover:underline" href="{{ route('towns.show', [$g->county->slug, $g->town->slug]) }}">{{ $g->town->name }}</a><span aria-hidden="true">/</span>@endif
            <span class="text-ink">{{ $g->name }}</span>
        </nav>
        <div class="mt-6">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-white px-3 py-1 text-sm font-black text-leaf-dark">Mobile dog groomer</span>
                @if($claimed)<span class="inline-flex items-center gap-1 rounded-full bg-leaf px-3 py-1 text-sm font-black text-white"><x-icon name="badge" class="size-4"/>Claimed by owner</span>
                @else<span class="rounded-full bg-white px-3 py-1 text-sm font-black text-muted">Listed via Google</span>@endif
                @if($g->tier === 'featured')<span class="rounded-full bg-blush px-3 py-1 text-sm font-black text-coral-ink"><x-icon name="sparkle" class="mr-1 inline size-3"/>Featured placement</span>@endif
                @if($g->tier === 'video_premium')<span class="rounded-full bg-ink px-3 py-1 text-sm font-black text-white"><x-icon name="sparkle" class="mr-1 inline size-3"/>Video Premium</span>@endif
            </div>
            <h1 class="mt-4 font-serif text-4xl font-black tracking-tight sm:text-6xl lg:text-7xl">{{ $g->name }}</h1>
            <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-lg text-muted">
                <span class="flex items-center gap-2"><x-icon name="pin" class="text-leaf"/>{{ $place }}, {{ $g->county->name }}</span>
                @if($rating)<span class="flex items-center gap-2 font-bold text-ink"><x-icon name="star" class="fill-[#f3b542] text-[#f3b542]"/>{{ number_format($rating, 1) }}<span class="font-normal text-muted">from {{ number_format($g->reviewCount()) }} Google reviews{{ $g->ratingAsOf() ? ', as of '.$g->ratingAsOf()->format('M Y') : '' }}</span></span>
                @elseif($g->reviewCount() > 0)<span class="text-base text-muted">{{ $g->reviewCount() }} {{ \Illuminate\Support\Str::plural('Google review', $g->reviewCount()) }} so far</span>@endif
            </div>
        </div>
    </div>
</section>

<section class="mx-auto grid max-w-[1240px] gap-8 px-5 py-10 sm:px-8 lg:grid-cols-[1fr_380px]">
    <article>
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="profile-visual sm:col-span-2 sm:row-span-2"><span>{{ $g->initials() }}</span></div>
            <div class="rounded-[28px] bg-ink p-6 text-white">
                <x-icon name="badge" class="size-7 text-[#72d5bd]"/>
                <strong class="mt-8 block font-serif text-2xl">{{ $claimed ? 'Owner confirmed' : 'Not yet claimed' }}</strong>
                <p class="mt-2 text-sm leading-6 text-[#bcd8d3]">{{ $claimed ? 'The owner has confirmed and manages this profile.' : 'Is this yours? Claim it free to confirm and expand it.' }}</p>
            </div>
            <div class="rounded-[28px] bg-blush p-6">
                <x-icon name="clock" class="size-7 text-coral-ink"/>
                <strong class="mt-8 block font-serif text-2xl">{{ $claimed && $g->owner_updated_at ? ($g->source === 'self_registered' ? 'Added by owner' : 'Updated by owner') : 'Source dated' }}</strong>
                <p class="mt-2 text-sm leading-6 text-[#72504b]">@if($claimed && $g->source === 'self_registered'){{ $g->owner_updated_at?->format('j M Y') }}. Details provided by the owner.@elseif($claimed && $g->owner_updated_at){{ $g->owner_updated_at->format('j M Y') }}. Rating and review count are from Google{{ $g->ratingAsOf() ? ', as of '.$g->ratingAsOf()->format('M Y') : '' }}.@else Details from Google{{ $g->ratingAsOf() ? ', as of '.$g->ratingAsOf()->format('j M Y') : '' }}.@endif</p>
            </div>
        </div>

        <section class="card-surface mt-10 rounded-[32px] p-7 sm:p-9" aria-labelledby="about">
            <span class="eyebrow">About the groomer</span>
            <h2 id="about" class="sr-only">About {{ $g->name }}</h2>
            <p class="mt-5 text-xl leading-9 text-[#294e49]">{{ $g->description ?: 'This groomer has not added a description yet. Contact them to talk about your dog, your preferred care style, their availability and an exact quote.' }}</p>

            <div class="mt-10 grid gap-8 sm:grid-cols-2">
                <div>
                    <h2 class="font-serif text-2xl font-black">Services &amp; pricing</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse($services as $s)<span class="chip">{{ $s }}</span>@empty
                            <p class="text-sm leading-6 text-muted">The owner has not added services or a price guide yet. Contact them directly, or check back once the listing is claimed.</p>
                        @endforelse
                    </div>
                </div>
                <div>
                    <h2 class="font-serif text-2xl font-black">Service area</h2>
                    <p class="mt-4 text-sm leading-6 text-muted">
                        @if($g->service_area_notes){{ $g->service_area_notes }}@else Not specified by the owner yet. Until then we only know the business's listed address, not how far they travel. Ask them if they cover your postcode.@endif
                        @if($g->service_radius_miles) Travels up to {{ $g->service_radius_miles }} miles.@endif
                    </p>
                </div>
            </div>
        </section>

        <section class="card-surface mt-6 rounded-[32px] p-7 sm:p-9" aria-labelledby="hours-h">
            <h2 id="hours-h" class="font-serif text-2xl font-black">Opening hours</h2>
            @if($hours)
                <div class="mt-4 grid gap-1" data-hours>
                    @foreach($hours as $row)
                        <div class="hour-row" data-day="{{ $row['day'] }}"><span>{{ $row['label'] }}</span><span class="text-muted">{{ $row['time'] }}</span></div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-sm text-muted">No opening hours listed. Contact the groomer to arrange a time.</p>
            @endif
        </section>

        @if($g->formatted_address)
            <section class="mt-6 rounded-[32px] bg-ink p-7 text-white sm:p-9">
                <h2 class="font-serif text-2xl font-black">Listed address</h2>
                <p class="mt-3 flex items-start gap-3 leading-7 text-[#bcd8d3]"><x-icon name="pin" class="mt-1 text-coral-soft"/>{{ $g->formatted_address }}</p>
                <p class="mt-3 text-sm leading-6 text-[#9bbdb7]">This is the address on the business's Google listing. Mobile groomers travel to you, so it may not be where they work from.</p>
            </section>
        @endif

        @if($g->lat && $g->lng && $g->source !== 'self_registered')
            <div class="mt-6"><x-map :groomers="[$g]" :label="'Map showing '.$g->name"/></div>
        @endif

        @if($nearby->isNotEmpty())
            <h2 class="mt-12 font-serif text-2xl font-black">Other groomers in {{ $place }}</h2>
            <div class="mt-4 grid gap-4">@foreach($nearby as $n)<x-groomer-card :g="$n"/>@endforeach</div>
        @endif
    </article>

    <aside class="h-fit lg:sticky lg:top-28">
        <div class="rounded-[34px] bg-ink p-7 text-white shadow-[0_25px_70px_rgba(7,59,58,.25)]">
            <x-rating :g="$g" variant="panel"/>
            @if($g->googleReviewsUrl())
                <a href="{{ $g->googleReviewsUrl() }}" rel="nofollow noopener" target="_blank" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-[#72d5bd] underline"><x-icon name="star" class="size-4"/>Read recent reviews on Google</a>
            @endif
            <p class="mt-3 text-sm leading-6 text-[#bcd8d3]">Prices vary by breed, coat condition, size and service, so ask for a quote.</p>

            @if($tel)
                <a href="tel:{{ $tel }}" class="btn btn-coral mt-6 w-full"><x-icon name="phone"/>Call {{ $g->phone }}</a>
            @endif
            @if($g->website)
                <a href="{{ $g->website }}" rel="nofollow noopener" target="_blank" class="btn btn-ghost mt-3 w-full"><x-icon name="globe"/>Visit website</a>
            @endif

            <form id="enquiry" method="post" action="{{ route('groomers.enquire', [$g->county->slug, $g->town?->slug ?? 'area', $g->slug]) }}" class="mt-7 border-t border-white/15 pt-6">
                @csrf
                <h2 class="font-serif text-2xl font-black">Send an enquiry</h2>
                @if(session('enquiry_sent'))
                    <p role="status" class="mt-4 rounded-2xl bg-white/10 p-4 text-sm leading-6"><x-icon name="check" class="mr-1 inline size-4 text-[#72d5bd]"/>@if($claimed)Thanks, your enquiry has been sent to {{ $g->name }}, who will contact you directly.@else Thanks, your enquiry is logged. This listing has not been claimed yet, so we cannot promise a reply. For the quickest answer, call them on the number above.@endif</p>
                @else
                    <div class="mt-4 grid gap-3">
                        <div><label class="label" for="e-name">Your name</label><input id="e-name" name="owner_name" value="{{ old('owner_name') }}" required class="field field-dark" autocomplete="name">@error('owner_name')<p class="mt-1 text-sm text-coral-soft">{{ $message }}</p>@enderror</div>
                        <div><label class="label" for="e-contact">Phone or email</label><input id="e-contact" name="contact" value="{{ old('contact') }}" required class="field field-dark" autocomplete="email">@error('contact')<p class="mt-1 text-sm text-coral-soft">{{ $message }}</p>@enderror</div>
                        <div><label class="label" for="e-pc">Your postcode</label><input id="e-pc" name="owner_postcode" value="{{ old('owner_postcode') }}" required class="field field-dark" autocomplete="postal-code">@error('owner_postcode')<p class="mt-1 text-sm text-coral-soft">{{ $message }}</p>@enderror</div>
                        <div><label class="label" for="e-date">Preferred day or time</label><input id="e-date" name="preferred_date" value="{{ old('preferred_date') }}" class="field field-dark" placeholder="Any weekday morning"></div>
                        <div><label class="label" for="e-notes">About your dog</label><textarea id="e-notes" name="notes" rows="3" class="field field-dark" placeholder="Breed, size, anything they should know">{{ old('notes') }}</textarea></div>
                        <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty<input name="website_url" tabindex="-1" autocomplete="off"></label></div>
                        <button class="btn btn-coral w-full">Send enquiry</button>
                        <p class="text-xs leading-5 text-[#9bbdb7]">This is not a live booking calendar. {{ $claimed ? $g->name.' will confirm by phone or email.' : 'Unclaimed listings may not receive enquiries.' }} Your details are shared only to answer your enquiry. <a class="underline" href="{{ route('privacy') }}">Privacy notice</a>.</p>
                    </div>
                @endif
            </form>
        </div>

        <div class="card-surface mt-4 rounded-[28px] p-6">
            <strong class="font-serif text-xl">Before you book</strong>
            <div class="mt-4 space-y-3 text-sm text-muted">
                @foreach(['Discuss your dog’s temperament', 'Confirm what the quote includes', 'Ask about water and power needs'] as $tip)
                    <p class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 text-leaf"/>{{ $tip }}</p>
                @endforeach
            </div>
        </div>

        @unless($claimed)
            <div class="mt-4 rounded-[28px] bg-butter p-6">
                <strong class="font-serif text-xl">Is this your business?</strong>
                <p class="mt-2 text-sm leading-6 text-[#5c4b16]">Claim it free to correct your details, add your service area and prices, and receive enquiries.</p>
                <a href="{{ route('claim.create', ['groomer' => $g->slug]) }}" class="btn btn-ink mt-4">Claim this listing</a>
            </div>
        @endunless
    </aside>
</section>
@endsection

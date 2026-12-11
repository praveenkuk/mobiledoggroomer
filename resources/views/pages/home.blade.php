@extends('layouts.app')
@section('description', 'Find a trusted mobile dog groomer who comes to your door. '.number_format($totalGroomers).' groomers across '.count($counties).' UK counties, with real Google ratings.')
@section('head')
    <link rel="preload" as="image" href="{{ asset('images/hero-1100.webp') }}" imagesrcset="{{ asset('images/hero-640.webp') }} 640w, {{ asset('images/hero-1100.webp') }} 1100w" imagesizes="(min-width:1024px) 560px, 92vw" fetchpriority="high">
@endsection

@section('content')
<section class="hero-shell relative isolate overflow-hidden bg-ink text-white">
    <div class="hero-glow"></div>
    <div class="mx-auto grid max-w-[1380px] items-center gap-12 px-5 py-14 sm:px-8 lg:min-h-[700px] lg:grid-cols-[1.05fr_.95fr] lg:py-20">
        <div class="relative z-10">
            <p class="reveal inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold"><x-icon name="sparkle" class="size-4 text-[#ff9d92]"/>Care that comes to your door</p>
            <h1 class="reveal reveal-2 mt-6 max-w-3xl font-serif text-[clamp(3.2rem,7vw,6.2rem)] font-black leading-[.94] tracking-[-.05em]">Less travel.<br><span class="text-coral-soft">More tail wags.</span></h1>
            <p class="reveal reveal-3 mt-7 max-w-xl text-lg leading-8 text-fog sm:text-xl">Find mobile dog groomers who cover your area, with real Google ratings and review counts so you know who people trust.</p>

            <form action="{{ route('search') }}" method="get" class="reveal reveal-4 mt-9 max-w-2xl rounded-[26px] bg-white p-2.5 text-ink shadow-[0_28px_80px_rgba(0,0,0,.28)]">
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label class="relative flex flex-1 items-center" for="home-location">
                        <x-icon name="pin" class="pointer-events-none absolute left-4 text-leaf"/>
                        <span class="sr-only">Town or postcode</span>
                        <input id="home-location" name="location" required autocomplete="postal-code" placeholder="Enter your town or postcode" class="field h-14 rounded-[18px] border-0 bg-[#f1f7f5] pl-12 text-base">
                    </label>
                    <button class="btn btn-coral h-14 rounded-[18px] px-7 text-base"><x-icon name="search"/>Find my groomer</button>
                </div>
                <div class="flex flex-wrap gap-x-5 gap-y-2 px-3 pb-1 pt-3 text-sm text-muted">
                    <span class="flex items-center gap-1.5"><x-icon name="shield" class="size-4 text-leaf"/>Free to search</span>
                    <span class="flex items-center gap-1.5"><x-icon name="badge" class="size-4 text-leaf"/>Claimed listings are labelled</span>
                    <span class="flex items-center gap-1.5"><x-icon name="star" class="size-4 text-coral"/>Real Google ratings</span>
                </div>
            </form>
        </div>

        <div class="relative mx-auto w-full max-w-[590px]">
            <img src="{{ asset('images/hero-1100.webp') }}" srcset="{{ asset('images/hero-640.webp') }} 640w, {{ asset('images/hero-1100.webp') }} 1100w" sizes="(min-width:1024px) 560px, 92vw"
                 alt="A mobile dog groomer brushing a golden doodle on the table beside her grooming van" width="1100" height="733" fetchpriority="high"
                 class="aspect-[.92] w-full rounded-[42px] object-cover object-[72%_50%] shadow-[0_35px_90px_rgba(0,0,0,.35)] ring-1 ring-white/20">
            <div class="floating-card float-one">
                <span class="grid size-10 place-items-center rounded-full bg-mint text-leaf-dark"><x-icon name="badge"/></span>
                <div><strong class="block text-ink">Ratings from Google</strong><span class="text-sm text-muted">Real review counts</span></div>
            </div>
            <div class="floating-card float-two">
                <x-icon name="heart" class="size-7 fill-coral text-coral"/>
                <div><strong class="block text-ink">{{ number_format($totalGroomers) }} groomers</strong><span class="text-sm text-muted">across {{ count($counties) }} counties</span></div>
            </div>
        </div>
    </div>
</section>

<section id="counties" class="mx-auto max-w-[1380px] scroll-mt-24 px-5 py-20 sm:px-8 lg:py-28">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div class="max-w-3xl">
            <span class="eyebrow">Browse by county</span>
            <h2 class="section-title mt-4">Start with where you live.</h2>
        </div>
        <p class="max-w-md text-lg leading-8 text-muted">Pick a county to see its groomers by town, or use the search above for a postcode.</p>
    </div>
    <div class="mt-12 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach($counties as $c)
            <a href="{{ route('counties.show', $c['slug']) }}" class="county-tile">
                <div class="flex items-start justify-between gap-3"><strong>{{ $c['name'] }}</strong><x-icon name="arrow" class="mt-1 size-4 text-leaf"/></div>
                <div>
                    <span class="count">{{ $c['listing_count'] }} groomers</span>
                    <div class="bar mt-2" aria-hidden="true"><i style="width: {{ max(6, round($c['listing_count'] / $maxCount * 100)) }}%"></i></div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section id="how-it-works" class="bg-mist py-20 lg:py-24">
    <div class="mx-auto max-w-[1380px] px-5 sm:px-8">
        <div class="max-w-3xl">
            <span class="eyebrow">Designed for confident choices</span>
            <h2 class="section-title mt-4">A directory that reduces doubt.</h2>
            <p class="mt-5 text-lg leading-8 text-muted">The useful facts sit where you need them, so you can go from postcode to the right groomer without feeling lost.</p>
        </div>
        <div class="mt-12 grid gap-5 md:grid-cols-3">
            @php
                $benefits = [
                    ['Search the area they cover', 'Search by town, county or postcode and see who is listed near you.', 'tone-mint'],
                    ['See who people trust', 'Every listing shows its Google star rating and how many reviews sit behind it.', 'tone-coral'],
                    ['Know what you are looking at', 'Claimed listings are confirmed by the owner. Unclaimed ones are marked as listed via Google.', 'tone-yellow'],
                ];
            @endphp
            @foreach($benefits as $i => [$title, $copy, $tone])
                <article class="experience-card {{ $tone }}">
                    <span>{{ $i + 1 }}</span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $copy }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1380px] px-5 py-20 sm:px-8">
    <div class="rounded-[40px] bg-ink p-8 text-white sm:p-12 lg:flex lg:items-center lg:justify-between lg:gap-12">
        <div>
            <p class="font-black text-seafoam">For mobile groomers</p>
            <h2 class="mt-3 max-w-3xl font-serif text-4xl font-black sm:text-5xl">Own your profile. Grow on your terms.</h2>
            <p class="mt-4 max-w-2xl leading-7 text-[#bcd8d3]">You are probably already listed. Claim your listing for free to correct your details and add your service area. Any paid promotion is always labelled.</p>
        </div>
        <a href="{{ route('claim.create') }}" class="btn btn-coral mt-7 shrink-0 px-7 lg:mt-0">Claim your free profile</a>
    </div>
</section>
@endsection

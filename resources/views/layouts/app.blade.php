<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | Mobile Dog Groomer UK @else Mobile Dog Groomer UK: find a trusted groomer who comes to you @endif</title>
    <meta name="description" content="@yield('description', 'Find and compare mobile dog groomers across the UK. Real Google ratings, clear claimed-listing labels, and groomers who come to your door.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Mobile Dog Groomer UK">
    <meta property="og:title" content="@yield('title', 'Mobile Dog Groomer UK')">
    <meta property="og:description" content="@yield('description', 'Find and compare mobile dog groomers across the UK.')">
    <meta property="og:image" content="{{ asset('images/og-icon.png') }}">
    <meta name="theme-color" content="#073b3a">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    @if(config('mdg.google_site_verification'))<meta name="google-site-verification" content="{{ config('mdg.google_site_verification') }}">@endif
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded-full focus:bg-coral focus:px-4 focus:py-2 focus:font-black focus:text-ink">Skip to content</a>

<div class="bg-coral px-4 py-2 text-center text-sm font-bold text-ink">A calmer way to find trusted mobile dog care across the UK</div>

<header class="sticky top-0 z-50 border-b border-white/10 bg-ink/95 text-white shadow-[0_12px_30px_rgba(2,32,31,.12)] backdrop-blur-xl">
    <div class="mx-auto flex h-[76px] max-w-[1440px] items-center justify-between px-5 sm:px-8">
        <a href="{{ route('home') }}" class="group flex items-center gap-3 font-black tracking-tight" aria-label="Mobile Dog Groomer UK, home">
            <span class="grid size-12 place-items-center overflow-hidden rounded-[18px] bg-cream shadow-[0_8px_24px_rgba(0,0,0,.18)] transition group-hover:-rotate-3 group-hover:scale-105">
                <img src="{{ asset('images/logo-mark.webp') }}" alt="" width="46" height="42" class="h-auto w-[46px]">
            </span>
            <span class="leading-tight">Mobile Dog<br><span class="font-medium text-seafoam">Groomer UK</span></span>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-bold lg:flex" aria-label="Main">
            <a class="nav-link" href="{{ route('search') }}" @if(request()->routeIs('search')) aria-current="page" @endif>Find a groomer</a>
            <a class="nav-link" href="{{ route('home') }}#counties">Browse by county</a>
            <a class="nav-link" href="{{ route('home') }}#how-it-works">How it works</a>
            <a class="nav-link" href="{{ route('claim.create') }}" @if(request()->routeIs('claim.*')) aria-current="page" @endif>For groomers</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('search') }}" class="btn btn-coral hidden px-5 sm:inline-flex"><x-icon name="search"/>Search</a>
            <details class="relative lg:hidden" data-mobile-menu>
                <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full border border-white/20 bg-white/10 [&::-webkit-details-marker]:hidden" aria-label="Menu"><x-icon name="menu"/></summary>
                <div class="absolute right-0 top-14 w-64 rounded-3xl bg-white p-3 text-ink shadow-2xl">
                    <a class="block rounded-2xl px-4 py-3 font-bold hover:bg-mist" href="{{ route('search') }}">Find a groomer</a>
                    <a class="block rounded-2xl px-4 py-3 font-bold hover:bg-mist" href="{{ route('home') }}#counties">Browse by county</a>
                    <a class="block rounded-2xl px-4 py-3 font-bold hover:bg-mist" href="{{ route('home') }}#how-it-works">How it works</a>
                    <a class="block rounded-2xl px-4 py-3 font-bold hover:bg-mist" href="{{ route('claim.create') }}">For groomers</a>
                </div>
            </details>
        </div>
    </div>
</header>

<main id="main">
    @yield('content')
</main>

<footer class="mt-24 overflow-hidden bg-ink-deep text-[#d6e8e4]">
    <div class="mx-auto grid max-w-[1440px] gap-12 px-5 py-14 sm:px-8 lg:grid-cols-[1.3fr_1fr_1fr_1fr]">
        <div>
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center overflow-hidden rounded-2xl bg-cream"><img src="{{ asset('images/logo-mark.webp') }}" alt="" width="45" height="41" loading="lazy" class="h-auto w-[45px]"></span>
                <strong class="text-lg text-white">Mobile Dog Groomer UK</strong>
            </div>
            <p class="mt-5 max-w-sm leading-7 text-[#a9c9c3]">A UK directory of mobile dog groomers with real Google ratings, clear claimed-listing labels and no hidden promotion.</p>
        </div>
        <div>
            <h2 class="font-black text-white">Find care</h2>
            <div class="mt-4 grid gap-3 text-sm">
                <a class="w-fit hover:text-white" href="{{ route('search') }}">Search groomers</a>
                <a class="w-fit hover:text-white" href="{{ route('home') }}#counties">Browse by county</a>
            </div>
        </div>
        <div>
            <h2 class="font-black text-white">For businesses</h2>
            <div class="mt-4 grid gap-3 text-sm">
                <a class="w-fit hover:text-white" href="{{ route('business.create') }}">Add your business</a>
                <a class="w-fit hover:text-white" href="{{ route('claim.create') }}">Claim a profile</a>
                @auth
                    <a class="w-fit hover:text-white" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}">{{ auth()->user()->isAdmin() ? 'Admin' : 'My account' }}</a>
                @else
                    <a class="w-fit hover:text-white" href="{{ route('login') }}">Groomer login</a>
                @endauth
            </div>
        </div>
        <div>
            <h2 class="font-black text-white">About the data</h2>
            <p class="mt-4 text-sm leading-6 text-[#a9c9c3]">Listings are imported from Google, with the date shown on each profile. Owners can claim a listing for free to correct and expand it. Paid positions are always labelled "Featured" or "Video Premium".</p>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-3 px-5 py-6 text-sm text-[#86aaa4] sm:flex-row sm:px-8">
            <p>&copy; {{ date('Y') }} Mobile Dog Groomer UK</p>
            <nav aria-label="Legal" class="flex flex-wrap gap-x-5 gap-y-1">
                <a class="hover:text-white" href="{{ route('privacy') }}">Privacy</a>
                <a class="hover:text-white" href="{{ route('terms') }}">Terms</a>
                <a class="hover:text-white" href="{{ route('cookies') }}">Cookies</a>
                <a class="hover:text-white" href="{{ route('contact') }}">Contact</a>
            </nav>
        </div>
    </div>
</footer>
</body>
</html>

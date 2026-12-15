@extends('layouts.app')
@section('title', $q ? "Mobile dog groomers near $q" : 'Find a mobile dog groomer')
@section('content')
<section class="relative overflow-hidden bg-ink px-5 py-12 text-white">
    <div class="absolute -right-20 -top-44 size-[30rem] rounded-full bg-coral/15 blur-3xl"></div>
    <div class="relative mx-auto max-w-[1440px]">
        <p class="font-black text-seafoam">Find care nearby</p>
        <div class="mt-2 flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
                <h1 class="font-serif text-4xl font-black tracking-tight sm:text-6xl">Groomers near {{ $q ?: 'you' }}</h1>
                <p class="mt-3 max-w-xl text-[#bfd8d3]">Compare Google ratings, review counts and claimed status in one place.</p>
            </div>
            <form action="{{ route('search') }}" method="get" class="flex w-full max-w-xl gap-2 rounded-2xl bg-white p-2 text-ink shadow-2xl">
                <label class="relative flex-1">
                    <span class="sr-only">Town or postcode</span>
                    <x-icon name="pin" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-leaf"/>
                    <input name="location" value="{{ $q }}" placeholder="Town or postcode" class="field h-12 border-0 bg-[#f1f7f5] pl-10">
                </label>
                <button class="btn btn-coral rounded-xl"><x-icon name="search"/>Search</button>
            </form>
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1440px] px-5 py-8 sm:px-8">
    <form action="{{ route('search') }}" method="get" class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <input type="hidden" name="location" value="{{ $q }}">
        <div>
            <strong class="text-xl">{{ number_format($groomers->total()) }} groomer{{ $groomers->total() === 1 ? '' : 's' }} found</strong>
            <p class="mt-1 text-sm text-muted">{{ $note ?? 'Featured and Video Premium positions are labelled, and never change a rating.' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <label class="flex min-h-11 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-bold">
                <input type="checkbox" name="claimed" value="1" @checked($claimedOnly) class="size-4 accent-[#16826a]" onchange="this.form.submit()"> Claimed only
            </label>
            <label class="flex min-h-11 items-center gap-2 text-sm font-bold">Sort
                <select name="sort" class="field min-h-11 w-auto rounded-full bg-white py-2 pr-8" onchange="this.form.submit()">
                    <option value="rating" @selected($sort === 'rating')>Highest rated</option>
                    <option value="reviews" @selected($sort === 'reviews')>Most reviewed</option>
                </select>
            </label>
            <noscript><button class="btn btn-ink">Apply</button></noscript>
        </div>
    </form>

    @if($groomers->count())<div class="mb-6"><x-map :groomers="$groomers->getCollection()" label="Map of the search results on this page"/></div>@endif
    <div class="grid gap-4">
        @forelse($groomers as $g)
            <x-groomer-card :g="$g"/>
        @empty
            <div class="rounded-[28px] border border-dashed border-[#9fcfc3] bg-white p-12 text-center">
                <h2 class="font-serif text-3xl font-black">No matching groomers yet</h2>
                <p class="mx-auto mt-2 max-w-md text-muted">Try a nearby town, the first part of your postcode, or remove a filter. Not listed yet? Groomers can add their business for free.</p>
                <a href="{{ route('claim.create') }}" class="btn btn-ink mt-6">Add your business</a>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $groomers->links() }}</div>
</section>
@endsection

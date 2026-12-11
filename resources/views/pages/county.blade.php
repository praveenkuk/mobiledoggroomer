@extends('layouts.app')
@section('title', "Mobile dog groomers in {$county->name}")
@section('description', "{$county->listing_count} mobile dog groomers across {$county->name}, with real Google ratings and review counts. Browse by town.")
@section('content')
<section class="bg-mist px-5 py-10 sm:px-8">
    <div class="mx-auto max-w-[1240px]">
        <nav aria-label="Breadcrumb" class="text-sm font-bold text-leaf-dark"><a class="hover:underline" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-ink">{{ $county->name }}</span></nav>
        <div class="mt-6 grid items-end gap-6 lg:grid-cols-[1fr_auto]">
            <div>
                <h1 class="font-serif text-5xl font-black tracking-tight sm:text-7xl">Mobile dog groomers in {{ $county->name }}</h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-muted">{{ $county->intro_copy ?: "{$county->listing_count} groomers listed across {$county->name}. Each listing shows its real Google rating and review count. Unclaimed listings are free for their owner to take over." }}</p>
            </div>
            <div class="rounded-[28px] bg-ink px-8 py-6 text-white"><strong class="block font-serif text-5xl">{{ $county->listing_count }}</strong><span class="text-sm text-seafoam">groomers listed</span></div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    @if($towns->isNotEmpty())
        <h2 class="font-serif text-2xl font-black">Browse by town</h2>
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach($towns as $t)
                <a class="chip-line" href="{{ route('towns.show', [$county->slug, $t->slug]) }}">{{ $t->name }} <span class="ml-2 text-muted">{{ $t->groomers_count }}</span></a>
            @endforeach
        </div>
    @endif

    <h2 class="mt-12 font-serif text-2xl font-black">Top groomers in {{ $county->name }}</h2>
    <div class="mt-5"><x-map :groomers="$groomers->getCollection()" label="Map of the groomers listed on this page"/></div>
    <div class="mt-5 grid gap-4">
        @foreach($groomers as $g)<x-groomer-card :g="$g"/>@endforeach
    </div>
    <div class="mt-8">{{ $groomers->links() }}</div>
</section>
@endsection

@extends('layouts.app')
@section('title', "Mobile dog groomers in {$town->name}, {$county->name}")
@section('description', $groomers->total().' mobile dog '.\Illuminate\Support\Str::plural('groomer', $groomers->total())." covering {$town->name} in {$county->name}, with Google ratings and review counts shown as of the date listed.")
@php
    $paras = \App\Support\LocalContent::townParagraphs($town, $county);
    $nearby = $county->towns()->whereKeyNot($town->id)->where('listing_count', '>', 0)->orderByDesc('listing_count')->orderBy('name')->limit(8)->get();
@endphp
@section('content')
<section class="bg-mist px-5 py-10 sm:px-8">
    <div class="mx-auto max-w-[1240px]">
        <nav aria-label="Breadcrumb" class="text-sm font-bold text-leaf-dark"><a class="hover:underline" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <a class="hover:underline" href="{{ route('counties.show', $county->slug) }}">{{ $county->name }}</a> <span aria-hidden="true">/</span> <span class="text-ink">{{ $town->name }}</span></nav>
        <h1 class="mt-6 font-serif text-5xl font-black tracking-tight sm:text-7xl">Mobile dog groomers in {{ $town->name }}</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-muted">{{ $town->intro_copy ?: "{$groomers->total()} groomers listed in {$town->name}, {$county->name}. Ratings and review counts come straight from Google." }}</p>
    </div>
</section>
<section class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <div class="mb-6"><x-map :groomers="$groomers->getCollection()" label="Map of the groomers listed on this page"/></div>
    <div class="grid gap-4">@foreach($groomers as $g)<x-groomer-card :g="$g"/>@endforeach</div>
    <div class="mt-8">{{ $groomers->links() }}</div>

    <section class="mt-14 max-w-3xl" aria-labelledby="about-town">
        <h2 id="about-town" class="font-serif text-2xl font-black">Mobile dog grooming in {{ $town->name }}</h2>
        @foreach($paras as $p)<p class="mt-4 leading-8 text-[#294e49]">{{ $p }}</p>@endforeach
    </section>
    @if($nearby->isNotEmpty())
        <section class="mt-10" aria-labelledby="nearby-h">
            <h2 id="nearby-h" class="font-serif text-2xl font-black">Nearby areas in {{ $county->name }}</h2>
            <div class="mt-4 flex flex-wrap gap-2">@foreach($nearby as $t)<a class="chip-line" href="{{ route('towns.show', [$county->slug, $t->slug]) }}">{{ $t->name }} <span class="ml-2 text-muted">{{ $t->listing_count }}</span></a>@endforeach</div>
            <p class="mt-3 text-sm"><a class="font-bold text-leaf-dark underline" href="{{ route('counties.show', $county->slug) }}">All of {{ $county->name }}</a></p>
        </section>
    @endif
    <x-faq :items="\App\Support\LocalContent::sharedFaqs()" :heading="'Mobile dog grooming in '.$town->name.': common questions'"/>
</section>
@endsection

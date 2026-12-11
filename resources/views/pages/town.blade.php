@extends('layouts.app')
@section('title', "Mobile dog groomers in {$town->name}, {$county->name}")
@section('description', "{$groomers->total()} mobile dog groomers covering {$town->name} in {$county->name}, with real Google ratings and review counts.")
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
</section>
@endsection

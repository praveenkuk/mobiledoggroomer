@extends('layouts.app')
@section('title', $heading)
@section('description', $summary)
@section('content')
<div class="mx-auto max-w-3xl px-5 py-12 sm:px-8">
    <p class="font-bold text-leaf-dark">Mobile Dog Groomer UK</p>
    <h1 class="mt-2 font-serif text-4xl font-black sm:text-5xl">{{ $heading }}</h1>
    <p class="mt-4 text-sm text-muted">Last updated {{ $updated ?? '11 December 2026' }}</p>
    <div class="prose-legal mt-8">
        @yield('body')
    </div>
</div>
@endsection

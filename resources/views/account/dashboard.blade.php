@extends('layouts.app')
@section('title', 'My account')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('account._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">My listings</h1>
    <p class="mt-3 max-w-2xl text-muted">Hello {{ auth()->user()->name }}. Keep your profile accurate and dog owners can see exactly what you offer.</p>
    <div class="mt-6"><x-flash/></div>
    @if($newLeads)<a href="{{ route('account.leads') }}" class="mb-6 block rounded-2xl bg-butter px-5 py-4 font-bold">You have {{ $newLeads }} new {{ Str::plural('enquiry', $newLeads) }}. View them</a>@endif
    <div class="space-y-4">
        @forelse($groomers as $g)
            <article class="card-surface flex flex-wrap items-center justify-between gap-4 rounded-[28px] p-6">
                <div>
                    <h2 class="font-serif text-2xl font-black">{{ $g->name }}</h2>
                    <p class="text-sm text-muted">{{ $g->town?->name ?? $g->county->name }} · <a class="underline" href="{{ $g->url() }}" target="_blank" rel="noopener">View public page</a></p>
                    <p class="mt-2 text-sm">Profile: {{ $g->description ? 'description added' : 'no description yet' }}, {{ count($g->services_offered ?: []) }} services</p>
                </div>
                <a class="btn btn-ink" href="{{ route('account.edit', $g) }}">Edit profile</a>
            </article>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-muted">No listings are linked to your account yet.</p>
        @endforelse
    </div>
</div>
@endsection

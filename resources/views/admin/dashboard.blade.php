@extends('layouts.app')
@section('title', 'Admin')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('admin._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Overview</h1>
    <x-flash/>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <a href="{{ route('admin.claims') }}" class="card-surface rounded-[28px] p-6 {{ $pendingClaims ? 'bg-butter' : '' }}"><span class="text-sm text-muted">Claims to review</span><strong class="mt-2 block font-serif text-4xl">{{ $pendingClaims }}</strong></a>
        <a href="{{ route('admin.submissions') }}" class="card-surface rounded-[28px] p-6 {{ $pendingSubmissions ? 'bg-butter' : '' }}"><span class="text-sm text-muted">New businesses to review</span><strong class="mt-2 block font-serif text-4xl">{{ $pendingSubmissions }}</strong></a>
        <a href="{{ route('admin.leads', ['status' => 'new']) }}" class="card-surface rounded-[28px] p-6 {{ $newLeads ? 'bg-butter' : '' }}"><span class="text-sm text-muted">New enquiries</span><strong class="mt-2 block font-serif text-4xl">{{ $newLeads }}</strong></a>
        <div class="card-surface rounded-[28px] p-6"><span class="text-sm text-muted">Listings</span><strong class="mt-2 block font-serif text-4xl">{{ number_format($totalGroomers) }}</strong></div>
        <div class="card-surface rounded-[28px] p-6"><span class="text-sm text-muted">Claimed by owners</span><strong class="mt-2 block font-serif text-4xl">{{ number_format($claimedGroomers) }}</strong></div>
    </div>
    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        <section>
            <h2 class="font-serif text-2xl font-black">Latest claims</h2>
            <div class="mt-4 space-y-3">
                @forelse($latestClaims as $c)
                    <div class="card-surface rounded-2xl p-4"><strong>{{ $c->business_name }}</strong> <span class="chip ml-2">{{ $c->status }}</span><p class="mt-1 text-sm text-muted">{{ $c->business_email }} · {{ $c->created_at->diffForHumans() }}</p></div>
                @empty<p class="text-muted">No claims yet.</p>@endforelse
            </div>
        </section>
        <section>
            <h2 class="font-serif text-2xl font-black">Latest enquiries</h2>
            <div class="mt-4 space-y-3">
                @forelse($latestLeads as $l)
                    <div class="card-surface rounded-2xl p-4"><strong>{{ $l->owner_name }}</strong> → {{ $l->groomer->name }} <span class="chip ml-2">{{ $l->status }}</span><p class="mt-1 text-sm text-muted">{{ $l->created_at->diffForHumans() }}</p></div>
                @empty<p class="text-muted">No enquiries yet.</p>@endforelse
            </div>
        </section>
    </div>
</div>
@endsection

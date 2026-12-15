@extends('layouts.app')
@section('title', 'Listings')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('admin._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Listings</h1>
    <form method="get" action="{{ route('admin.listings') }}" class="mt-5 flex flex-wrap items-end gap-3">
        <div class="grow sm:max-w-md"><label class="label" for="q">Search name or address</label><input id="q" name="q" value="{{ $q }}" class="field" placeholder="Poochies, KT2, Croydon"></div>
        <div><label class="label" for="filter">Show</label>
            <select id="filter" name="filter" class="field min-h-12 w-auto rounded-full bg-white pr-8">
                <option value="">All listings</option>
                <option value="odd" @selected($odd)>Unusual characters in name</option>
                <option value="outreach" @selected($outreach)>Claim prospects (unclaimed, 10+ reviews, has website)</option>
            </select></div>
        <button class="btn btn-ink">Search</button>
    </form>
    <div class="mt-6"><x-flash/></div>
    <div class="card-surface overflow-hidden rounded-[24px]">
        <table class="w-full text-left text-sm">
            <thead class="bg-mist text-xs uppercase tracking-wide text-muted"><tr><th class="px-4 py-3">Name</th><th class="hidden px-4 py-3 sm:table-cell">Area</th>@if($outreach)<th class="px-4 py-3">Reviews</th><th class="hidden px-4 py-3 md:table-cell">Contact via</th>@endif<th class="px-4 py-3">Status</th><th class="px-4 py-3"></th></tr></thead>
            <tbody class="divide-y divide-line">
            @forelse($groomers as $g)
                <tr>
                    <td class="px-4 py-3 font-bold">{{ $g->name }}@unless($g->is_published)<span class="chip ml-2">hidden</span>@endunless</td>
                    <td class="hidden px-4 py-3 text-muted sm:table-cell">{{ $g->town?->name ?? $g->county->name }}</td>
                    @if($outreach)<td class="px-4 py-3">{{ $g->google_review_count }}</td><td class="hidden px-4 py-3 md:table-cell"><a class="underline" href="{{ $g->website }}" target="_blank" rel="noopener nofollow">{{ \Illuminate\Support\Str::limit(preg_replace('#^https?://(www\.)?#', '', $g->website), 38) }}</a></td>@endif
                    <td class="px-4 py-3">{{ $g->status }}</td>
                    <td class="px-4 py-3 text-right"><a class="font-bold text-leaf-dark underline" href="{{ route('admin.listings.edit', $g) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-muted">No listings match.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $groomers->links() }}</div>
</div>
@endsection

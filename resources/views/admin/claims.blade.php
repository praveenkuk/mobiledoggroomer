@extends('layouts.app')
@section('title', 'Claims')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('admin._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Claims</h1>
    <div class="mt-5 flex flex-wrap gap-2">
        @foreach(['pending', 'approved', 'rejected'] as $s)
            <a class="chip-line {{ $status === $s ? 'is-active' : '' }}" href="{{ route('admin.claims', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>
    <div class="mt-6"><x-flash/></div>

    <div class="space-y-4">
        @forelse($claims as $claim)
            <article class="card-surface rounded-[28px] p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl font-black">{{ $claim->business_name }}</h2>
                        <p class="text-sm text-muted">Sent {{ $claim->created_at->format('j M Y, H:i') }}</p>
                    </div>
                    <span class="chip">{{ $claim->status }}</span>
                </div>
                <dl class="mt-4 grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
                    <div><dt class="font-bold">Email</dt><dd><a class="underline" href="mailto:{{ $claim->business_email }}">{{ $claim->business_email }}</a></dd></div>
                    <div><dt class="font-bold">Phone</dt><dd>{{ $claim->phone }}</dd></div>
                    <div><dt class="font-bold">Postcode</dt><dd>{{ $claim->postcode }}</dd></div>
                    <div><dt class="font-bold">Areas covered</dt><dd>{{ $claim->coverage }}</dd></div>
                    <div class="sm:col-span-2"><dt class="font-bold">Listing</dt>
                        <dd>@if($claim->groomer)<a class="underline" href="{{ $claim->groomer->url() }}" target="_blank" rel="noopener">{{ $claim->groomer->name }}</a> ({{ $claim->groomer->town?->name ?? $claim->groomer->county->name }}) · Google phone: {{ $claim->groomer->phone ?: 'none' }}@else Not linked to a listing yet.@endif</dd></div>
                </dl>

                @if($claim->status === 'pending')
                    <div class="mt-5 flex flex-wrap items-end gap-3 border-t border-line pt-5">
                        <form method="post" action="{{ route('admin.claims.approve', $claim) }}" class="flex flex-wrap items-end gap-3">
                            @csrf
                            @unless($claim->groomer_id)
                                <div>
                                    <label class="label" for="g{{ $claim->id }}">Link to listing</label>
                                    <select id="g{{ $claim->id }}" name="groomer_id" required class="field">
                                        <option value="">Choose a listing…</option>
                                        @foreach($suggestions[$claim->id] ?? [] as $s)<option value="{{ $s->id }}">{{ $s->name }}, {{ $s->town?->name ?? $s->county->name }}</option>@endforeach
                                    </select>
                                </div>
                            @endunless
                            <button class="btn btn-ink" onclick="return confirm('Approve this claim and email the owner?')">Approve</button>
                        </form>
                        <form method="post" action="{{ route('admin.claims.reject', $claim) }}">
                            @csrf
                            <button class="btn btn-outline" onclick="return confirm('Reject this claim and email the claimant?')">Reject</button>
                        </form>
                    </div>
                    @unless($claim->groomer_id)
                        @if(empty($suggestions[$claim->id]) || $suggestions[$claim->id]->isEmpty())
                            <p class="mt-3 text-sm text-muted">No similar listing found. New listings for businesses not on Google cannot be added from here yet. Reply to the claimant by email.</p>
                        @endif
                    @endunless
                @elseif($claim->reviewed_at)
                    <p class="mt-4 text-sm text-muted">Reviewed {{ $claim->reviewed_at->format('j M Y, H:i') }}</p>
                @endif
            </article>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-muted">No {{ $status }} claims.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $claims->links() }}</div>
</div>
@endsection

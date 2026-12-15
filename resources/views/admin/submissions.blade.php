@extends('layouts.app')
@section('title', 'New businesses')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('admin._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">New businesses</h1>
    <p class="mt-2 text-muted">Businesses that asked to be added because they are not on Google. Approving creates a published, owner-claimed listing and emails the owner a set-password link.</p>
    <div class="mt-5 flex flex-wrap gap-2">
        @foreach(['pending', 'approved', 'rejected'] as $s)
            <a class="chip-line {{ $status === $s ? 'is-active' : '' }}" href="{{ route('admin.submissions', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>
    <div class="mt-6"><x-flash/></div>

    <div class="space-y-4">
        @forelse($submissions as $s)
            <article class="card-surface rounded-[28px] p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl font-black">{{ $s->business_name }}</h2>
                        <p class="text-sm text-muted">Sent {{ $s->created_at->format('j M Y, H:i') }}</p>
                    </div>
                    <span class="chip">{{ $s->status }}</span>
                </div>
                <dl class="mt-4 grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
                    <div><dt class="font-bold">Email</dt><dd><a class="underline" href="mailto:{{ $s->business_email }}">{{ $s->business_email }}</a></dd></div>
                    <div><dt class="font-bold">Phone</dt><dd>{{ $s->phone }}</dd></div>
                    <div><dt class="font-bold">Postcode</dt><dd>{{ $s->postcode }}</dd></div>
                    <div><dt class="font-bold">Area and county</dt><dd>{{ $s->area }}, {{ $s->county?->name ?? ($s->county_other ? $s->county_other.' (not covered yet)' : 'not given') }}</dd></div>
                    @if($s->website)<div><dt class="font-bold">Website</dt><dd><a class="underline" href="{{ $s->website }}" target="_blank" rel="noopener nofollow">{{ $s->website }}</a></dd></div>@endif
                    <div class="sm:col-span-2"><dt class="font-bold">Areas covered</dt><dd>{{ $s->coverage }}</dd></div>
                    @if($s->description)<div class="sm:col-span-2"><dt class="font-bold">Description</dt><dd>{{ $s->description }}</dd></div>@endif
                    @if($s->services)<div class="sm:col-span-2"><dt class="font-bold">Services</dt><dd>{{ implode(', ', $s->services) }}</dd></div>@endif
                    @if($s->groomer)<div class="sm:col-span-2"><dt class="font-bold">Listing created</dt><dd><a class="underline" href="{{ $s->groomer->url() }}" target="_blank" rel="noopener">{{ $s->groomer->name }}</a></dd></div>@endif
                </dl>

                @if($s->status === 'pending')
                    @if(($duplicates[$s->id] ?? collect())->isNotEmpty())
                        <div class="mt-4 rounded-2xl bg-butter p-4 text-sm">
                            <strong>This may already be listed.</strong> Similar listings (same phone or similar name):
                            <ul class="mt-2 list-disc pl-5">
                                @foreach($duplicates[$s->id] as $d)<li><a class="underline" href="{{ $d->url() }}" target="_blank" rel="noopener">{{ $d->name }}</a>, {{ $d->town?->name ?? $d->county->name }} · {{ $d->phone ?: 'no phone' }} · {{ $d->status }}</li>@endforeach
                            </ul>
                            <p class="mt-2">If it is the same business, reject this and ask the owner to claim the existing listing.</p>
                        </div>
                    @endif
                    <div class="mt-5 flex flex-wrap items-end gap-3 border-t border-line pt-5">
                        <form method="post" action="{{ route('admin.submissions.approve', $s) }}" class="flex flex-wrap items-end gap-3">
                            @csrf
                            <div>
                                <label class="label" for="c{{ $s->id }}">List under county</label>
                                <select id="c{{ $s->id }}" name="county_id" required class="field">
                                    <option value="">Choose a county…</option>
                                    @foreach($counties as $c)<option value="{{ $c->id }}" @selected($s->county_id === $c->id)>{{ $c->name }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label" for="t{{ $s->id }}">Area (optional)</label>
                                <select id="t{{ $s->id }}" name="town_id" class="field">
                                    <option value="">No area</option>
                                    @foreach(($s->county?->towns ?? collect())->sortBy('name') as $t)<option value="{{ $t->id }}" @selected(mb_strtolower($t->name) === mb_strtolower($s->area))>{{ $t->name }}</option>@endforeach
                                </select>
                            </div>
                            <button class="btn btn-ink" onclick="return confirm('Approve and publish this listing, and email the owner?')">Approve</button>
                        </form>
                        <form method="post" action="{{ route('admin.submissions.reject', $s) }}">
                            @csrf
                            <button class="btn btn-outline" onclick="return confirm('Reject this submission and email the owner?')">Reject</button>
                        </form>
                    </div>
                    <p class="mt-3 text-xs text-muted">The area list shows the areas in the county the owner chose. If you pick a different county, leave the area empty.</p>
                @elseif($s->reviewed_at)
                    <p class="mt-4 text-sm text-muted">Reviewed {{ $s->reviewed_at->format('j M Y, H:i') }}</p>
                @endif
            </article>
        @empty
            <p class="text-muted">Nothing here.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $submissions->links() }}</div>
</div>
@endsection

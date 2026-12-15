@extends('layouts.app')
@section('title', 'Enquiries')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('admin._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Enquiries</h1>
    <div class="mt-5 flex flex-wrap gap-2">
        <a class="chip-line {{ $status ? '' : 'is-active' }}" href="{{ route('admin.leads') }}">All</a>
        @foreach($statuses as $s)<a class="chip-line {{ $status === $s ? 'is-active' : '' }}" href="{{ route('admin.leads', ['status' => $s]) }}">{{ ucfirst($s) }}</a>@endforeach
    </div>
    <div class="mt-6"><x-flash/></div>
    <div class="space-y-4">
        @forelse($leads as $lead)
            <article class="card-surface rounded-[28px] p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl font-black">{{ $lead->owner_name }}</h2>
                        <p class="text-sm text-muted">for <a class="underline" href="{{ $lead->groomer->url() }}" target="_blank" rel="noopener">{{ $lead->groomer->name }}</a> ({{ $lead->groomer->status }}) · {{ $lead->created_at->format('j M Y, H:i') }}</p>
                    </div>
                    <form method="post" action="{{ route('admin.leads.update', $lead) }}" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <label class="sr-only" for="s{{ $lead->id }}">Status</label>
                        <select id="s{{ $lead->id }}" name="status" class="field !min-h-0 !py-2" onchange="this.form.submit()">
                            @foreach($statuses as $s)<option value="{{ $s }}" @selected($lead->status === $s)>{{ ucfirst($s) }}</option>@endforeach
                        </select>
                        <noscript><button class="btn btn-outline">Save</button></noscript>
                    </form>
                </div>
                <dl class="mt-4 grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
                    @if($lead->owner_phone)<div><dt class="font-bold">Phone</dt><dd>{{ $lead->owner_phone }}</dd></div>@endif
                    @if($lead->owner_email)<div><dt class="font-bold">Email</dt><dd><a class="underline" href="mailto:{{ $lead->owner_email }}">{{ $lead->owner_email }}</a></dd></div>@endif
                    <div><dt class="font-bold">Postcode</dt><dd>{{ $lead->owner_postcode }}</dd></div>
                    @if($lead->preferred_time_window)<div><dt class="font-bold">Preferred day or time</dt><dd>{{ $lead->preferred_time_window }}</dd></div>@endif
                    @if($lead->notes)<div class="sm:col-span-2"><dt class="font-bold">About the dog</dt><dd>{{ $lead->notes }}</dd></div>@endif
                    <div class="sm:col-span-2"><dt class="font-bold">Groomer contact</dt><dd>{{ $lead->groomer->phone ?: 'no phone' }}@if($lead->groomer->email) · {{ $lead->groomer->email }}@endif</dd></div>
                </dl>
            </article>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-muted">No enquiries here yet.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $leads->links() }}</div>
</div>
@endsection

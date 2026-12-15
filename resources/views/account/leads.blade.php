@extends('layouts.app')
@section('title', 'My enquiries')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('account._nav')
<div class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Enquiries</h1>
    <p class="mt-3 text-muted">Reply to people directly by phone or email. Mark each enquiry so you can see what is outstanding.</p>
    <div class="mt-6"><x-flash/></div>
    <div class="space-y-4">
        @forelse($leads as $lead)
            <article class="card-surface rounded-[28px] p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl font-black">{{ $lead->owner_name }}</h2>
                        <p class="text-sm text-muted">{{ $lead->created_at->format('j M Y, H:i') }} · {{ $lead->groomer->name }}</p>
                    </div>
                    <form method="post" action="{{ route('account.leads.update', $lead) }}">
                        @csrf @method('PATCH')
                        <label class="sr-only" for="s{{ $lead->id }}">Status</label>
                        <select id="s{{ $lead->id }}" name="status" class="field !min-h-0 !py-2" onchange="this.form.submit()">
                            @foreach(['new', 'contacted', 'completed', 'declined'] as $s)<option value="{{ $s }}" @selected($lead->status === $s)>{{ ucfirst($s) }}</option>@endforeach
                        </select>
                        <noscript><button class="btn btn-outline">Save</button></noscript>
                    </form>
                </div>
                <dl class="mt-4 grid gap-x-8 gap-y-2 text-sm sm:grid-cols-2">
                    @if($lead->owner_phone)<div><dt class="font-bold">Phone</dt><dd><a class="underline" href="tel:{{ preg_replace('/[^\d+]/', '', $lead->owner_phone) }}">{{ $lead->owner_phone }}</a></dd></div>@endif
                    @if($lead->owner_email)<div><dt class="font-bold">Email</dt><dd><a class="underline" href="mailto:{{ $lead->owner_email }}">{{ $lead->owner_email }}</a></dd></div>@endif
                    <div><dt class="font-bold">Postcode</dt><dd>{{ $lead->owner_postcode }}</dd></div>
                    @if($lead->preferred_time_window)<div><dt class="font-bold">Preferred day or time</dt><dd>{{ $lead->preferred_time_window }}</dd></div>@endif
                    @if($lead->notes)<div class="sm:col-span-2"><dt class="font-bold">About the dog</dt><dd>{{ $lead->notes }}</dd></div>@endif
                </dl>
            </article>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-muted">No enquiries yet. They will appear here and be emailed to you.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $leads->links() }}</div>
</div>
@endsection

@props(['g'])
@php
    $rating = $g->ratingValue();
    $claimed = $g->status === 'claimed';
@endphp
<article class="card-surface groomer-card p-5 sm:p-6">
    @if($g->tier !== 'free')
        <div class="absolute right-0 top-0 rounded-bl-2xl px-4 py-2 text-xs font-black {{ $g->tier === 'video_premium' ? 'bg-ink text-white' : 'bg-blush-soft text-coral-ink' }}">
            <x-icon name="sparkle" class="mr-1 inline size-3"/>{{ $g->tier === 'video_premium' ? 'Video Premium' : 'Featured' }}
        </div>
    @endif
    <div class="grid gap-5 sm:grid-cols-[78px_1fr_auto] sm:items-start">
        <div class="initials size-[72px] rounded-[22px] text-2xl sm:size-[78px] sm:rounded-[24px]" aria-hidden="true">{{ $g->initials() }}</div>
        <div class="min-w-0">
            <h2 class="font-serif text-2xl font-black leading-tight sm:text-[1.65rem]">
                <a href="{{ $g->url() }}" class="stretch hover:underline">{{ $g->name }}</a>
            </h2>
            <p class="mt-2 flex flex-wrap items-center gap-x-2 text-sm text-muted">
                <x-icon name="pin" class="size-4 text-leaf"/>{{ $g->town?->name ?? $g->county->name }}<span aria-hidden="true">·</span>{{ $g->county->name }}
            </p>
            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                @if($rating)
                    <span class="flex items-center gap-1.5 font-bold"><x-icon name="star" class="size-4 fill-[#f3b542] text-[#f3b542]"/>{{ number_format($rating, 1) }}<span class="font-normal text-muted">({{ number_format($g->google_review_count ?? 0) }} Google reviews)</span></span>
                @else
                    <span class="text-muted">No Google rating yet</span>
                @endif
                @if($claimed)
                    <span class="flex items-center gap-1.5 font-bold text-leaf-dark"><x-icon name="badge" class="size-4"/>Claimed by owner</span>
                @else
                    <span class="text-muted">Listed via Google</span>
                @endif
            </div>
        </div>
        <div class="sm:text-right">
            <span class="btn btn-ink w-full sm:w-auto" aria-hidden="true">View profile<x-icon name="arrow"/></span>
        </div>
    </div>
</article>

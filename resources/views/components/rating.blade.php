@props(['g', 'variant' => 'card'])
@php
    $count = $g->reviewCount();
    $asOf = $g->ratingAsOf();
@endphp
@if($g->hasReliableRating())
    @if($variant === 'panel')
        <span class="text-sm text-[#bcd8d3]">Google rating{{ $asOf ? ', as of '.$asOf->format('M Y') : '' }}</span>
        <p class="mt-1 flex items-baseline gap-2 font-serif text-5xl font-black">{{ number_format($g->ratingValue(), 1) }}<span class="text-base font-normal text-[#bcd8d3]">{{ number_format($count) }} reviews</span></p>
    @else
        <span class="flex flex-wrap items-center gap-1.5 font-bold"><x-icon name="star" class="size-4 fill-[#f3b542] text-[#f3b542]"/>{{ number_format($g->ratingValue(), 1) }}<span class="font-normal text-muted">({{ number_format($count) }} Google reviews{{ $asOf ? ', '.$asOf->format('M Y') : '' }})</span></span>
    @endif
@elseif($count > 0)
    @if($variant === 'panel')
        <span class="text-sm text-[#bcd8d3]">Google reviews</span>
        <p class="mt-1 font-serif text-3xl font-black">{{ $count }} {{ \Illuminate\Support\Str::plural('review', $count) }} so far</p>
        <p class="mt-1 text-sm text-[#bcd8d3]">Too few to give a fair score, so read them on Google below.</p>
    @else
        <span class="text-muted">{{ $count }} {{ \Illuminate\Support\Str::plural('Google review', $count) }} so far</span>
    @endif
@else
    @if($variant === 'panel')
        <p class="font-serif text-3xl font-black">Ask for a quote</p>
    @else
        <span class="text-muted">No Google rating yet</span>
    @endif
@endif

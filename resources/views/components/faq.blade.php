@props(['items', 'heading' => 'Questions people ask'])
@php
    // Built in a raw @php block: a literal @context inside a Blade echo would be compiled as a directive.
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($items)->map(fn ($i) => [
            '@type' => 'Question',
            'name' => $i[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i[1]],
        ])->values()->all(),
    ];
@endphp
@if(count($items))
<section class="mt-12" aria-labelledby="faq-h">
    <h2 id="faq-h" class="font-serif text-2xl font-black">{{ $heading }}</h2>
    <div class="mt-4 grid gap-3">
        @foreach($items as $i)
            <details class="card-surface rounded-[22px] p-5 [&_summary]:cursor-pointer">
                <summary class="font-bold">{{ $i[0] }}</summary>
                <p class="mt-3 text-sm leading-7 text-muted">{{ $i[1] }}</p>
            </details>
        @endforeach
    </div>
</section>
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif

@extends('layouts.app')
@section('title', 'Claim or add your mobile grooming business')
@section('description', 'Claim your free listing or add your mobile dog grooming business to the UK directory.')
@section('content')
<div class="mx-auto max-w-4xl px-5 py-12 sm:px-8">
    <div class="mb-8">
        <p class="font-bold text-leaf-dark">Free owner submission</p>
        <h1 class="mt-2 font-serif text-4xl font-black sm:text-5xl">{{ $groomer ? 'Claim '.$groomer->name : 'Claim or add your mobile grooming business' }}</h1>
        <p class="mt-4 max-w-2xl text-lg leading-8 text-muted">Send accurate business details and we will review them by hand. Claiming is free. Paid promotion, if you choose it later, is always labelled and never changes a rating.</p>
        <p class="mt-3 text-sm text-muted">Not on the site at all yet? <a class="font-bold text-leaf-dark underline" href="{{ route('business.create') }}">Add your business</a>.</p>
    </div>

    <div class="card-surface rounded-[2rem] p-6 sm:p-9">
        @if(session('claim_sent'))
            <div class="py-10 text-center" role="status">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-mint text-leaf-dark"><x-icon name="check" class="size-8"/></span>
                <h2 class="mt-4 font-serif text-3xl font-black">Claim sent for review</h2>
                <p class="mx-auto mt-3 max-w-lg text-muted">Thanks. We will check your details and email you once the listing is confirmed or updated.</p>
                <a href="{{ route('home') }}" class="btn btn-ink mt-6">Back to the homepage</a>
            </div>
        @else
            <form method="post" action="{{ route('claim.store') }}" class="space-y-5" novalidate>
                @csrf
                <input type="hidden" name="groomer_id" value="{{ old('groomer_id', $groomer?->id) }}">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label class="label" for="business_name">Business name</label><input id="business_name" name="business_name" value="{{ old('business_name', $groomer?->name) }}" required class="field" autocomplete="organization">@error('business_name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="business_email">Business email</label><input id="business_email" type="email" name="business_email" value="{{ old('business_email') }}" required class="field" autocomplete="email">@error('business_email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="phone">Public business phone</label><input id="phone" name="phone" value="{{ old('phone', $groomer?->phone) }}" required class="field" autocomplete="tel">@error('phone')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="postcode">Base postcode</label><input id="postcode" name="postcode" value="{{ old('postcode') }}" required class="field uppercase" autocomplete="postal-code"><p class="mt-1 text-xs text-muted">Used for matching only. It is never shown as a home address.</p>@error('postcode')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                </div>
                <div><label class="label" for="coverage">Areas you cover</label><textarea id="coverage" name="coverage" rows="4" required class="field" placeholder="Streatham, Norbury, Mitcham">{{ old('coverage') }}</textarea>@error('coverage')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty<input name="website_url" tabindex="-1" autocomplete="off"></label></div>
                <button class="btn btn-coral">Submit for review</button>
            </form>
        @endif
    </div>
</div>
@endsection

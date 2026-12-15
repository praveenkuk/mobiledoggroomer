@extends('layouts.app')
@section('title', 'Add your mobile dog grooming business')
@section('description', 'Is your mobile dog grooming business not listed yet? Add it free to the UK directory. Every submission is reviewed by hand.')
@section('content')
<div class="mx-auto max-w-4xl px-5 py-12 sm:px-8">
    <div class="mb-8">
        <p class="font-bold text-leaf-dark">Free for owners</p>
        <h1 class="mt-2 font-serif text-4xl font-black sm:text-5xl">Add your mobile grooming business</h1>
        <p class="mt-4 max-w-2xl text-lg leading-8 text-muted">Not on the site yet? Send your details and we will review them by hand. Already listed? <a class="font-bold text-leaf-dark underline" href="{{ route('claim.create') }}">Claim your existing listing</a> instead, so you do not end up with two.</p>
    </div>

    <div class="card-surface rounded-[2rem] p-6 sm:p-9">
        @if(session('business_sent'))
            <div class="py-10 text-center" role="status">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-mint text-leaf-dark"><x-icon name="check" class="size-8"/></span>
                <h2 class="mt-4 font-serif text-3xl font-black">Thanks, we have your details</h2>
                <p class="mx-auto mt-3 max-w-lg text-muted">We will check them and email you once your listing is live, or if we need anything else.</p>
                <a href="{{ route('home') }}" class="btn btn-ink mt-6">Back to the homepage</a>
            </div>
        @else
            <form method="post" action="{{ route('business.store') }}" class="space-y-5" novalidate>
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label class="label" for="business_name">Business name</label><input id="business_name" name="business_name" value="{{ old('business_name') }}" required maxlength="160" class="field" autocomplete="organization">@error('business_name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="business_email">Business email</label><input id="business_email" type="email" name="business_email" value="{{ old('business_email') }}" required class="field" autocomplete="email"><p class="mt-1 text-xs text-muted">You will log in with this, and enquiries are sent here.</p>@error('business_email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="phone">Public business phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required class="field" autocomplete="tel"><p class="mt-1 text-xs text-muted">Shown on your listing.</p>@error('phone')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="postcode">Base postcode</label><input id="postcode" name="postcode" value="{{ old('postcode') }}" required class="field uppercase" autocomplete="postal-code"><p class="mt-1 text-xs text-muted">Used to place you in the right area. It is never shown, and no map pin is shown for your listing.</p>@error('postcode')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="area">Town or area</label><input id="area" name="area" value="{{ old('area') }}" required maxlength="80" class="field" placeholder="Guildford">@error('area')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="county_id">County</label>
                        <select id="county_id" name="county_id" class="field">
                            <option value="">Not in this list</option>
                            @foreach($counties as $c)<option value="{{ $c->id }}" @selected(old('county_id') == $c->id)>{{ $c->name }}</option>@endforeach
                        </select>@error('county_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2"><label class="label" for="county_other">If your county is not listed, type it here</label><input id="county_other" name="county_other" value="{{ old('county_other') }}" maxlength="80" class="field">@error('county_other')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror<p class="mt-1 text-xs text-muted">We are adding counties over time. We will tell you when yours is covered.</p></div>
                    <div class="sm:col-span-2"><label class="label" for="website">Website (optional)</label><input id="website" type="url" name="website" value="{{ old('website') }}" class="field" placeholder="https://">@error('website')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                </div>
                <div><label class="label" for="coverage">Areas you cover</label><textarea id="coverage" name="coverage" rows="3" required class="field" placeholder="Guildford, Woking, Godalming and surrounding villages">{{ old('coverage') }}</textarea>@error('coverage')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div><label class="label" for="description">About your business (optional)</label><textarea id="description" name="description" rows="4" maxlength="1500" class="field">{{ old('description') }}</textarea>@error('description')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <fieldset>
                    <legend class="label">Services you offer (optional)</legend>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach(config('mdg.services') as $s)
                            <label class="flex min-h-11 items-center gap-2 rounded-full border border-line bg-white px-4 text-sm font-bold"><input type="checkbox" name="services[]" value="{{ $s }}" class="size-4" @checked(in_array($s, old('services', [])))> {{ $s }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty<input name="website_url" tabindex="-1" autocomplete="off"></label></div>
                <div>
                    <label class="flex items-start gap-3 text-sm leading-6"><input type="checkbox" name="consent" value="1" class="mt-1 size-4" @checked(old('consent')) required> <span>I own this business or am authorised to add it, the details are accurate, and I have read the <a class="underline" href="{{ route('terms') }}">terms</a> and <a class="underline" href="{{ route('privacy') }}">privacy notice</a>.</span></label>
                    @error('consent')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-coral">Submit for review</button>
            </form>
        @endif
    </div>
</div>
@endsection

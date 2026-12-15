@extends('layouts.app')
@section('title', 'Edit '.$g->name)
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('account._nav')
@php $selected = old('services', $g->services_offered ?: []); @endphp
<div class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
    <a class="text-sm font-bold text-leaf-dark underline" href="{{ route('account.dashboard') }}">&larr; My listings</a>
    <h1 class="mt-3 font-serif text-4xl font-black">{{ $g->name }}</h1>
    <p class="mt-2 text-muted">What you enter here appears on your public page. Your Google rating, name and address come from Google and are not editable.</p>
    <div class="mt-6"><x-flash/></div>
    <form method="post" action="{{ route('account.update', $g) }}" class="card-surface mt-4 space-y-6 rounded-[2rem] p-6 sm:p-9">
        @csrf @method('PUT')
        <div>
            <label class="label" for="description">About your business</label>
            <textarea id="description" name="description" rows="6" maxlength="1500" class="field" placeholder="How long you have been grooming, the kinds of dogs you work with, what your van offers">{{ old('description', $g->description) }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <fieldset>
            <legend class="label">Services you offer</legend>
            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                @foreach($allServices as $s)
                    <label class="flex items-center gap-3 rounded-xl border border-line px-3 py-2 text-sm"><input type="checkbox" name="services[]" value="{{ $s }}" class="size-4" @checked(in_array($s, $selected, true))> {{ $s }}</label>
                @endforeach
            </div>
        </fieldset>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="service_area_notes">Areas you cover</label>
                <textarea id="service_area_notes" name="service_area_notes" rows="3" class="field" placeholder="Croydon, Sutton, Mitcham and surrounding villages">{{ old('service_area_notes', $g->service_area_notes) }}</textarea>
                @error('service_area_notes')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="service_radius_miles">How far you travel (miles)</label>
                <input id="service_radius_miles" type="number" min="1" max="200" name="service_radius_miles" value="{{ old('service_radius_miles', $g->service_radius_miles) }}" class="field">
                @error('service_radius_miles')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="phone">Public phone number</label>
                <input id="phone" name="phone" value="{{ old('phone', $g->phone) }}" class="field" autocomplete="tel">
                @error('phone')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="website">Website</label>
                <input id="website" name="website" type="url" value="{{ old('website', $g->website) }}" class="field" placeholder="https://">
                @error('website')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="label" for="email">Email for enquiries</label>
            <input id="email" name="email" type="email" value="{{ old('email', $g->email) }}" class="field" autocomplete="email">
            <p class="mt-1 text-xs text-muted">Not shown publicly. New enquiries are emailed here.</p>
            @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <p class="rounded-2xl bg-mist px-4 py-3 text-sm text-muted">Opening hours, photos and prices cannot be edited here yet. Email {{ config('mdg.contact_email') }} if something is wrong.</p>
        <button class="btn btn-coral">Save changes</button>
    </form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Contact us')
@section('description', 'Contact Mobile Dog Groomer UK about a listing, a claim or anything else.')
@section('content')
<div class="mx-auto max-w-3xl px-5 py-12 sm:px-8">
    <p class="font-bold text-leaf-dark">Mobile Dog Groomer UK</p>
    <h1 class="mt-2 font-serif text-4xl font-black sm:text-5xl">Contact us</h1>
    <p class="mt-4 text-lg leading-8 text-muted">Questions, corrections, or a listing you want removed? Write to <a class="font-bold text-leaf-dark underline" href="mailto:{{ config('mdg.contact_email') }}">{{ config('mdg.contact_email') }}</a> or use the form below. We read everything and reply by email.</p>

    <div class="card-surface mt-8 rounded-[2rem] p-6 sm:p-9">
        @if(session('contact_sent'))
            <div class="py-8 text-center" role="status">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-mint text-leaf-dark"><x-icon name="check" class="size-8"/></span>
                <h2 class="mt-4 font-serif text-3xl font-black">Message sent</h2>
                <p class="mt-3 text-muted">Thanks, we will reply by email.</p>
            </div>
        @else
            <form method="post" action="{{ route('contact.send') }}" class="space-y-5" novalidate>
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label class="label" for="c-name">Your name</label><input id="c-name" name="name" value="{{ old('name') }}" required class="field" autocomplete="name">@error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="c-email">Your email</label><input id="c-email" type="email" name="email" value="{{ old('email') }}" required class="field" autocomplete="email">@error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                </div>
                <div><label class="label" for="c-msg">Message</label><textarea id="c-msg" name="message" rows="6" required class="field">{{ old('message') }}</textarea>@error('message')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
                <div class="absolute -left-[9999px]" aria-hidden="true"><label>Leave empty<input name="website_url" tabindex="-1" autocomplete="off"></label></div>
                <button class="btn btn-coral">Send message</button>
                <p class="text-xs text-muted">We use your details only to reply. See our <a class="underline" href="{{ route('privacy') }}">privacy notice</a>.</p>
            </form>
        @endif
    </div>
</div>
@endsection

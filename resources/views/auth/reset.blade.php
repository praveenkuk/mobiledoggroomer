@extends('layouts.app')
@section('title', 'Choose a password')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
<div class="mx-auto max-w-md px-5 py-14 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Choose a password</h1>
    <p class="mt-3 text-muted">At least 10 characters.</p>
    <div class="card-surface mt-8 rounded-[2rem] p-6 sm:p-8">
        <form method="post" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="field" autocomplete="username">@error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="password">New password</label><input id="password" type="password" name="password" required class="field" autocomplete="new-password">@error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="password_confirmation">Repeat password</label><input id="password_confirmation" type="password" name="password_confirmation" required class="field" autocomplete="new-password"></div>
            <button class="btn btn-coral w-full">Save password</button>
        </form>
    </div>
</div>
@endsection

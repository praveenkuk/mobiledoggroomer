@extends('layouts.app')
@section('title', 'Change password')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('account._nav')
<div class="mx-auto max-w-md px-5 py-10 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Change password</h1>
    <div class="mt-6"><x-flash/></div>
    <form method="post" action="{{ route('account.password.update') }}" class="card-surface mt-4 space-y-5 rounded-[2rem] p-6 sm:p-8">
        @csrf @method('PUT')
        <div><label class="label" for="current_password">Current password</label><input id="current_password" type="password" name="current_password" required class="field" autocomplete="current-password">@error('current_password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <div><label class="label" for="password">New password</label><input id="password" type="password" name="password" required class="field" autocomplete="new-password"><p class="mt-1 text-xs text-muted">At least 10 characters.</p>@error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <div><label class="label" for="password_confirmation">Repeat new password</label><input id="password_confirmation" type="password" name="password_confirmation" required class="field" autocomplete="new-password"></div>
        <button class="btn btn-coral">Save password</button>
    </form>
</div>
@endsection

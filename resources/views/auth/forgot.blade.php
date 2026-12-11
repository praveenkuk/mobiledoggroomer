@extends('layouts.app')
@section('title', 'Reset your password')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
<div class="mx-auto max-w-md px-5 py-14 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Reset your password</h1>
    <p class="mt-3 text-muted">Enter the email on your account and we will send you a link.</p>
    <div class="card-surface mt-8 rounded-[2rem] p-6 sm:p-8">
        <x-flash/>
        <form method="post" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field" autocomplete="email">@error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <button class="btn btn-coral w-full">Send reset link</button>
        </form>
    </div>
</div>
@endsection

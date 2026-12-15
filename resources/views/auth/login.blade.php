@extends('layouts.app')
@section('title', 'Log in')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
<div class="mx-auto max-w-md px-5 py-14 sm:px-8">
    <h1 class="font-serif text-4xl font-black">Log in</h1>
    <p class="mt-3 text-muted">For groomers with a claimed listing. Dog owners do not need an account.</p>
    <div class="card-surface mt-8 rounded-[2rem] p-6 sm:p-8">
        <x-flash/>
        <form method="post" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field" autocomplete="username">@error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="password">Password</label><input id="password" type="password" name="password" required class="field" autocomplete="current-password"></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4"> Keep me logged in</label>
            <button class="btn btn-coral w-full">Log in</button>
            <p class="text-center text-sm"><a class="font-bold text-leaf-dark underline" href="{{ route('password.request') }}">Forgot your password?</a></p>
        </form>
    </div>
    <p class="mt-6 text-center text-sm text-muted">Not claimed yet? <a class="font-bold text-leaf-dark underline" href="{{ route('claim.create') }}">Claim your listing</a>.</p>
</div>
@endsection

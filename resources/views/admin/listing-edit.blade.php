@extends('layouts.app')
@section('title', 'Edit '.$g->name)
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
@include('admin._nav')
<div class="mx-auto max-w-2xl px-5 py-10 sm:px-8">
    <a class="text-sm font-bold text-leaf-dark underline" href="{{ route('admin.listings') }}">&larr; All listings</a>
    <h1 class="mt-3 font-serif text-4xl font-black">{{ $g->name }}</h1>
    <p class="mt-2 text-sm text-muted">{{ $g->formatted_address }} · <a class="underline" href="{{ $g->url() }}" target="_blank" rel="noopener">View public page</a></p>
    <div class="mt-6"><x-flash/></div>
    <form method="post" action="{{ route('admin.listings.update', $g) }}" class="card-surface mt-4 space-y-5 rounded-[2rem] p-6 sm:p-9">
        @csrf @method('PUT')
        <div>
            <label class="label" for="name">Business name</label>
            <input id="name" name="name" value="{{ old('name', $g->name) }}" required maxlength="160" class="field">
            @error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="slug">Page address (slug)</label>
            <input id="slug" name="slug" value="{{ old('slug', $g->slug) }}" required maxlength="160" class="field">
            <p class="mt-1 text-xs text-muted">Lowercase letters, numbers and hyphens. Changing it changes the page's web address, and the old address will stop working.</p>
            @error('slug')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-3 text-sm font-bold"><input type="checkbox" name="is_published" value="1" class="size-4" @checked(old('is_published', $g->is_published))> Show this listing on the site</label>
        <button class="btn btn-coral">Save</button>
    </form>
</div>
@endsection

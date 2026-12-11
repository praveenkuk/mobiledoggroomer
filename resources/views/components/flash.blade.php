@if(session('status'))<p role="status" class="mb-5 rounded-2xl bg-mint px-4 py-3 text-sm font-bold text-leaf-dark">{{ session('status') }}</p>@endif
@if(session('error'))<p role="alert" class="mb-5 rounded-2xl bg-blush px-4 py-3 text-sm font-bold text-coral-ink">{{ session('error') }}</p>@endif

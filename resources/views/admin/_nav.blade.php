<div class="border-b border-line bg-white">
    <div class="mx-auto flex max-w-[1240px] flex-wrap items-center justify-between gap-3 px-5 py-3 sm:px-8">
        <nav aria-label="Admin" class="flex flex-wrap gap-2">
            <a class="chip-line {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">Overview</a>
            <a class="chip-line {{ request()->routeIs('admin.claims*') ? 'is-active' : '' }}" href="{{ route('admin.claims') }}">Claims</a>
            <a class="chip-line {{ request()->routeIs('admin.submissions*') ? 'is-active' : '' }}" href="{{ route('admin.submissions') }}">New businesses</a>
            <a class="chip-line {{ request()->routeIs('admin.leads*') ? 'is-active' : '' }}" href="{{ route('admin.leads') }}">Enquiries</a>
            <a class="chip-line {{ request()->routeIs('admin.listings*') ? 'is-active' : '' }}" href="{{ route('admin.listings') }}">Listings</a>
        </nav>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="chip-line">Log out</button></form>
    </div>
</div>

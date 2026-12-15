<div class="border-b border-line bg-white">
    <div class="mx-auto flex max-w-[1240px] flex-wrap items-center justify-between gap-3 px-5 py-3 sm:px-8">
        <nav aria-label="Account" class="flex flex-wrap gap-2">
            <a class="chip-line {{ request()->routeIs('account.dashboard', 'account.edit') ? 'is-active' : '' }}" href="{{ route('account.dashboard') }}">My listings</a>
            <a class="chip-line {{ request()->routeIs('account.leads') ? 'is-active' : '' }}" href="{{ route('account.leads') }}">Enquiries</a>
            <a class="chip-line {{ request()->routeIs('account.password') ? 'is-active' : '' }}" href="{{ route('account.password') }}">Password</a>
        </nav>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="chip-line">Log out</button></form>
    </div>
</div>

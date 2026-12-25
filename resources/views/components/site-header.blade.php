<header class="site-header border-b border-line bg-ground">
    <div class="mx-auto flex min-h-16 w-full flex-wrap items-center gap-x-8 px-5 py-2 sm:px-8">
        <x-logo class="text-lg" />
        <nav aria-label="Main" class="order-last flex w-full items-center gap-5 whitespace-nowrap text-sm font-medium text-ink sm:order-none sm:w-auto">
            <a href="{{ route('feed') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('feed')])>Home</a>
            <a href="{{ route('explore') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('explore')])>Explore</a>
            <a href="{{ route('users.index') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('users.index')])>People</a>
            <a href="{{ route('messages.index') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('messages.*')])>Messages</a>
            <a href="{{ route('notifications.index') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'underline' => request()->routeIs('notifications.index')])>Alerts</a>
        </nav>
        <div class="ml-auto flex items-center gap-3">
            @auth
                <x-button :href="route('posts.create')">New post</x-button>
                <a href="{{ route('users.show', auth()->user()) }}" aria-label="Your profile"><x-avatar :user="auth()->user()" /></a>
            @else
                <x-button :href="route('login')">Log in</x-button>
            @endauth
        </div>
    </div>
</header>

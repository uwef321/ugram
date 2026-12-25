@props(['user'])

<header class="flex flex-col gap-5 sm:flex-row sm:gap-8">
    <x-avatar :user="$user" size="size-28 sm:size-44" class="shrink-0 text-5xl" />
    <div class="min-w-0">
        <h1 class="text-4xl font-bold wrap-break-word sm:text-6xl">{{ $user->name }}</h1>
        <p class="text-muted wrap-anywhere">{{ '@'.$user->username }}</p>
        @if ($user->bio)
            <p class="mt-3 max-w-prose whitespace-pre-line wrap-break-word">{{ $user->bio }}</p>
        @endif
        <ul class="mt-1 flex flex-wrap gap-x-6">
            <x-user.count :label="Str::plural('photo', $user->posts_count)" :value="$user->posts_count" />
            <x-user.count :label="Str::plural('follower', $user->followers_count)" :value="$user->followers_count" :href="route('users.followers', $user)" :data-followers-of="$user->id" />
            <x-user.count label="following" :value="$user->following_count" :href="route('users.following', $user)" />
        </ul>
        <div class="mt-3 flex flex-wrap gap-3">
            @if ($user->is(auth()->user()))
                <x-button :href="route('profile.edit')" variant="quiet">Edit profile</x-button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button variant="ghost">Log out</x-button>
                </form>
            @else
                <x-user.follow-button :user="$user" />
                <x-button :href="route('messages.show', $user)" variant="quiet">Message</x-button>
            @endif
        </div>
    </div>
</header>

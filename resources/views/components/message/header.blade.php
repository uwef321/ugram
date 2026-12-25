@props(['partner'])

<header class="flex items-center gap-5 border-b border-line px-5 sm:px-8">
    <x-message.link :href="route('messages.index')" class="shrink-0 lg:hidden">All chats</x-message.link>
    <a href="{{ route('users.show', $partner) }}" class="flex min-h-14 min-w-0 items-center gap-3 text-sm underline-offset-4 -outline-offset-2 hover:underline">
        <x-avatar :user="$partner" size="size-9" class="shrink-0" />
        <div class="min-w-0">
            <h2 class="truncate font-bold">{{ $partner->name }}</h2>
            <p class="truncate text-muted">{{ '@'.$partner->username }}</p>
        </div>
    </a>
</header>

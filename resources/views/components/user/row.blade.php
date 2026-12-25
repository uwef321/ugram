@props(['user'])

<div {{ $attributes->class('flex items-center gap-4 py-2') }}>
    <a href="{{ route('users.show', $user) }}" class="group flex min-w-0 flex-1 items-center gap-3">
        <x-avatar :user="$user" size="size-12" class="shrink-0" />
        <span class="min-w-0">
            <span class="block truncate font-bold underline-offset-4 group-hover:underline">{{ $user->name }}</span>
            <span class="block truncate text-sm text-muted">{{ '@'.$user->username }}</span>
        </span>
    </a>
    <x-user.follow-button :user="$user" />
</div>

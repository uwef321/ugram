@props(['person', 'current' => false])

<a
    href="{{ route('messages.show', $person) }}"
    @if ($current) aria-current="page" @endif
    @class(['flex min-h-14 items-center gap-3 border-b border-line px-5 py-2 text-sm -outline-offset-2 hover:bg-raised sm:px-8', 'bg-raised' => $current])
>
    <x-avatar :user="$person" size="size-9" class="shrink-0" />
    <span class="min-w-0 flex-1">{{ $slot }}</span>
</a>

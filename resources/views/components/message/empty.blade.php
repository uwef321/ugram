@props(['hasQuickStarts' => false])

<div class="px-5 pb-4 text-sm sm:px-8">
    @if ($hasQuickStarts)
        <p>You have no chats yet. These are the people you follow.</p>
    @else
        <p>You have no chats yet. People you follow are listed here so you can write to them.</p>
        <x-message.link :href="route('explore')">Look through Explore</x-message.link>
    @endif
</div>

@props(['posts'])

<div data-feed-pages {{ $attributes->class('flex flex-wrap gap-3') }}>
    @if ($posts->hasMorePages())
        <x-button :href="$posts->nextPageUrl()" variant="quiet" rel="next" data-feed-next>Show older photos</x-button>
    @endif
    @unless ($posts->onFirstPage())
        <x-button :href="route('feed')" variant="ghost">Back to the newest</x-button>
    @endunless
</div>

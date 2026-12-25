@props(['post'])

<a href="{{ route('posts.show', $post) }}" class="flex h-full flex-col text-white underline-offset-2 hover:underline focus-visible:outline-white">
    <span class="relative block min-h-0 flex-1">
        <img data-shared="{{ route('posts.show', $post) }}" src="{{ $post->imageUrl() }}" alt="{{ $post->caption ? Str::limit($post->caption, 100) : 'Photo' }}" loading="lazy" class="absolute inset-0 size-full object-cover">
        @if ($post->is_liked)
            <x-explore.loop @class(['-scale-x-100' => $post->id % 2, 'rotate-180' => $post->id % 3 === 0]) />
        @endif
    </span>
    <span class="block truncate py-1.5 text-xs"><span class="sr-only">by </span>{{ $post->user->name }}</span>
</a>

@props(['post'])

<a href="{{ route('posts.show', $post) }}" {{ $attributes->class('group relative block aspect-square overflow-hidden bg-sheet focus-visible:outline-ground focus-visible:-outline-offset-4') }}>
    <x-post.image :post="$post" class="size-full object-cover" />
    @if ($post->is_liked)
        <x-post.pencil-loop :turn="$post->id" stroke-width="1.8" />
        <span class="sr-only">You like this</span>
    @endif
    @if (isset($post->likes_count, $post->comments_count))
        <span class="absolute inset-x-0 bottom-0 bg-sheet px-2 py-1.5 text-xs text-ground opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100 sm:text-sm">
            {{ $post->likes_count }} {{ Str::plural('like', $post->likes_count) }}, {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}
        </span>
    @endif
</a>

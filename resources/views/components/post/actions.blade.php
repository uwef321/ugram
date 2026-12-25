@props(['post'])

<div {{ $attributes->class('flex items-center gap-6') }}>
    <x-post.like :post="$post" />
    <a href="{{ route('posts.show', $post) }}#comments" class="inline-flex min-h-11 items-center underline-offset-4 hover:underline">{{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}</a>
    <x-post.save :post="$post" />
</div>

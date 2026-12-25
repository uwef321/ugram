@props(['post'])

<p {{ $attributes->class('text-sm text-muted') }}>
    @if ($post->location)
        <span class="wrap-anywhere">{{ $post->location }},</span>
    @endif
    <a href="{{ route('posts.show', $post) }}" class="underline-offset-4 hover:underline"><x-post.time :at="$post->created_at" /></a>
</p>

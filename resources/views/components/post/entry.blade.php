@props(['post', 'eager' => false])

<article data-post aria-label="Photo by {{ $post->user->name }}">
    <x-post.photo :post="$post" :loading="$eager ? 'eager' : 'lazy'" />
    <div class="mt-2 max-w-prose">
        <a href="{{ route('users.show', $post->user) }}" class="inline-flex min-h-11 items-center font-bold wrap-anywhere underline-offset-4 hover:underline">{{ $post->user->name }}</a>
        <x-post.caption :post="$post" class="line-clamp-6" />
        <x-post.details :post="$post" class="mt-1" />
        <x-post.actions :post="$post" class="mt-1" />
    </div>
</article>

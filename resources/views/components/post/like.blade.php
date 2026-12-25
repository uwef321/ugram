@props(['post'])

<form method="POST" action="{{ route('likes.toggle', $post) }}" data-mark="liked">
    @csrf
    <input type="hidden" name="liked" value="{{ $post->is_liked ? 0 : 1 }}">
    <button aria-pressed="{{ $post->is_liked ? 'true' : 'false' }}" class="group inline-flex min-h-11 min-w-11 cursor-pointer items-center gap-2 underline-offset-4 hover:underline">
        <x-icon name="heart" class="-ml-0.5 size-6 group-aria-pressed:fill-current group-aria-pressed:text-mark" />
        <span class="sr-only">Like</span>
        <span class="tabular-nums" data-likes>{{ $post->likes_count }}</span>
    </button>
</form>

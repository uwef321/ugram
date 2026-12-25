@props(['comment'])

<li class="flex items-start justify-between gap-4">
    <div class="min-w-0">
        <p>
            <a href="{{ route('users.show', $comment->user) }}" class="font-bold wrap-anywhere underline-offset-4 hover:underline">{{ $comment->user->name }}</a>
            <x-post.time :at="$comment->created_at" class="ml-1 text-sm text-muted" />
        </p>
        <p class="whitespace-pre-line wrap-anywhere">{{ $comment->body }}</p>
    </div>
    @can('delete', $comment)
        <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="-mt-2.5">
            @csrf
            @method('DELETE')
            <button aria-label="Delete comment by {{ $comment->user->name }}" class="min-h-11 cursor-pointer text-sm underline underline-offset-4">Delete</button>
        </form>
    @endcan
</li>

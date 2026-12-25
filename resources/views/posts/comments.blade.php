<section id="comments" aria-labelledby="comments-title" class="mt-3 border-t border-line pt-5">
    <h2 id="comments-title" class="sr-only">Comments</h2>
    <x-post.comment-form :post="$post" />
    @if ($comments->isEmpty())
        <p class="mt-4 text-muted">No comments yet.</p>
    @else
        <ul class="mt-5 space-y-4">
            @foreach ($comments as $comment)
                <x-post.comment :comment="$comment" />
            @endforeach
        </ul>
        <x-user.pager :pages="$comments" />
    @endif
</section>

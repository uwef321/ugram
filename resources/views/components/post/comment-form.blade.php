@props(['post'])

<form method="POST" action="{{ route('comments.store', $post) }}" data-send-once>
    @csrf
    <label for="body" class="sr-only">Your comment</label>
    <div class="flex items-end">
        <textarea id="body" name="body" rows="1" maxlength="1000" required placeholder="Write a comment" aria-describedby="body-error" class="field-sizing-content max-h-40 min-h-11 min-w-0 flex-1 resize-none rounded-control border border-ink bg-surface px-3 py-2.5 text-base leading-snug placeholder:text-muted">{{ old('body') }}</textarea>
        <x-button>Post</x-button>
    </div>
    <x-form.error name="body" />
</form>

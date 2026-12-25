@props(['post'])

<form method="POST" action="{{ route('saves.toggle', $post) }}" data-mark="saved">
    @csrf
    <input type="hidden" name="saved" value="{{ $post->is_saved ? 0 : 1 }}">
    <button aria-label="Save" aria-pressed="{{ $post->is_saved ? 'true' : 'false' }}" class="group inline-flex min-h-11 min-w-11 cursor-pointer items-center underline-offset-4 hover:underline aria-pressed:font-bold">
        <span class="group-aria-pressed:hidden">Save</span>
        <span class="hidden group-aria-pressed:inline">Saved</span>
    </button>
</form>

@props(['partner'])

<form method="post" action="{{ route('messages.store', $partner) }}" class="relative border-t-2 border-line px-5 has-[textarea:focus]:border-ink sm:px-8" data-chat-form>
    @csrf
    <x-button type="button" class="absolute bottom-full right-5 mb-3 sm:right-8" data-chat-jump hidden>New messages</x-button>
    <label for="message-body" class="sr-only">Message to {{ $partner->name }}</label>
    <div class="flex items-end gap-5">
        <textarea
            id="message-body"
            name="body"
            rows="1"
            maxlength="2000"
            required
            placeholder="Write to {{ $partner->name }}"
            aria-describedby="message-error"
            @error('body') aria-invalid="true" @enderror
            class="field-sizing-content max-h-40 min-h-14 min-w-0 flex-1 resize-none py-4 text-base outline-none placeholder:text-muted read-only:text-muted"
            data-chat-input
        >{{ old('body') }}</textarea>
        <button type="submit" class="min-h-14 cursor-pointer px-1 font-bold underline-offset-4 -outline-offset-2 hover:underline disabled:text-muted" data-chat-send>Send</button>
    </div>
    <p id="message-error" role="alert" class="pb-3 text-sm font-bold text-mark empty:hidden" data-chat-error>{{ $errors->first('body') }}</p>
</form>

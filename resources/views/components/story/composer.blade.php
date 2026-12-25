@php($error = $errors->story->first('image'))

<dialog data-story-composer @if ($error) data-story-reopen @endif aria-labelledby="story-composer-title" class="m-auto w-[min(22rem,calc(100vw-2rem))] bg-ground p-5 text-ink backdrop:bg-sheet/80">
    <div class="mb-4 flex items-center justify-between gap-4">
        <h2 id="story-composer-title" class="font-bold">Add a story</h2>
        <form method="dialog">
            <button class="-mr-2 min-h-11 cursor-pointer px-2 text-sm underline-offset-4 hover:underline">Cancel</button>
        </form>
    </div>

    <form method="post" action="{{ route('stories.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="relative flex aspect-[2/3] max-h-[52dvh] w-full cursor-pointer flex-col justify-end border border-ink p-4 hover:bg-raised has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required aria-describedby="story-composer-hint" class="sr-only" data-story-file>
            <span class="font-bold">Choose a photo</span>
            <span id="story-composer-hint" class="text-sm text-muted">JPG, PNG or WebP, up to 8 MB. It comes down after 24 hours.</span>
            <img alt="" hidden class="absolute inset-0 size-full bg-sheet object-contain" data-story-preview>
        </label>

        @if ($error)
            <p role="alert" class="mt-3 text-sm text-mark">{{ $error }}</p>
        @endif

        <x-button class="mt-4 w-full">Share story</x-button>
    </form>
</dialog>

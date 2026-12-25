<div>
    <label data-picker class="relative flex aspect-[4/3] w-full cursor-pointer flex-col items-start justify-end border border-dashed border-ink bg-raised p-5 has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent data-chosen:border-solid data-chosen:bg-sheet data-dragging:border-solid data-dragging:bg-line">
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required aria-describedby="image-hint image-error" class="sr-only">
        <span class="font-bold underline underline-offset-4">Choose a photo</span>
        <span id="image-hint" class="mt-1 text-sm">You can also drop one here. JPG, PNG or WebP, up to 8 MB.</span>
        <img alt="Preview of your photo" class="absolute inset-0 size-full object-contain" data-picker-preview hidden>
    </label>
    <button type="button" class="min-h-11 cursor-pointer underline underline-offset-4" data-picker-change hidden>Choose another photo</button>
    <p id="image-error" role="alert" class="mt-2 text-sm font-bold text-mark empty:hidden" data-picker-error>{{ $errors->first('image') }}</p>
</div>

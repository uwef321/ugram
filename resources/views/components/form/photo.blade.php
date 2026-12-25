@props(['name', 'label', 'user'])

<div data-photo-field>
    <div class="flex items-end gap-5">
        <div class="relative size-28 shrink-0">
            <x-avatar :user="$user" size="size-28" class="text-4xl" />
            <img data-photo-preview src="data:," alt="Preview of your new photo" class="absolute inset-0 size-28 object-cover" hidden>
        </div>
        <div>
            <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp" class="peer sr-only" aria-describedby="{{ $name }}-hint @error($name) {{ $name }}-error @enderror">
            <label for="{{ $name }}" class="inline-flex min-h-11 cursor-pointer items-center rounded-control border border-ink px-5 text-sm font-bold hover:bg-raised peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">{{ $label }}</label>
            <p id="{{ $name }}-hint" class="mt-2 text-sm text-muted">JPG, PNG or WebP, up to 8 MB.</p>
        </div>
    </div>
    <x-form.error :name="$name" />
</div>

@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])

@php
    $invalid = $errors->has($name);
    $describedBy = collect([$hint ? "{$name}-hint" : null, $invalid ? "{$name}-error" : null])->filter()->implode(' ');
    $control = $attributes->merge([
        'id' => $name,
        'name' => $name,
        'aria-invalid' => $invalid ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ])->class([
        'block min-h-12 w-full rounded-control border bg-surface px-4 py-3 text-base text-ink placeholder:text-muted',
        'border-muted' => ! $invalid,
        'border-mark' => $invalid,
    ]);
@endphp

<div>
    <label for="{{ $name }}" class="mb-2 block text-sm font-bold">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea {{ $control }}>{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif {{ $control }}>
    @endif
    <x-form.error :name="$name" />
    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-2 text-sm text-muted">{{ $hint }}</p>
    @endif
</div>

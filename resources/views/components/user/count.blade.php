@props(['label', 'value', 'href' => null])

@php($tag = $href ? 'a' : 'span')

<li>
    <{{ $tag }} @if ($href) href="{{ $href }}" @endif @class(['inline-flex min-h-11 items-center gap-1', 'underline-offset-4 hover:underline' => $href])>
        <span {{ $attributes->class('font-bold tabular-nums') }}>{{ number_format($value) }}</span>
        <span>{{ $label }}</span>
    </{{ $tag }}>
</li>

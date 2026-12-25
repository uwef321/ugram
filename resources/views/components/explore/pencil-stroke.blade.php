@props(['upright' => false])

<svg {{ $attributes->class('text-mark') }} viewBox="{{ $upright ? '0 0 8 100' : '0 0 100 8' }}" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
    <path d="{{ $upright ? 'M3 1 6.500 0 5.500 34 7 70 5 100 2 97 2.500 62 1 30z' : 'M1 3 32 1l33 1.500L100 1l-2 4.500-36 1L28 5.500 0 7z' }}" />
</svg>

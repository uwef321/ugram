@props(['turn' => 0])

@php($direction = ['', '-scale-x-100', '-scale-y-100', 'rotate-180'][$turn % 4])

<svg {{ $attributes->class("pointer-events-none absolute inset-0 size-full text-mark {$direction}") }} viewBox="0 0 100 100" preserveAspectRatio="none" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true">
    <path pathLength="1" d="M61 7C41 3 17 7 8 24-1 43 3 76 21 88c19 11 53 9 67-6 12-15 9-50-2-64C75 6 52 4 33 11" />
</svg>

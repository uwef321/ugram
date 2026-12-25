@props(['href'])

<a href="{{ $href }}" {{ $attributes->class('inline-flex min-h-11 items-center text-sm font-bold underline underline-offset-4 hover:decoration-2') }}>{{ $slot }}</a>

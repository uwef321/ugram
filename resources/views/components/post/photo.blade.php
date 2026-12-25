@props(['post'])

<div data-photo class="relative w-fit touch-manipulation">
    <x-post.image :post="$post" {{ $attributes->class('block h-auto max-h-[85dvh] w-auto max-w-full select-none') }} />
    <x-post.pencil-loop :turn="$post->id" stroke-width="0.7" class="pencil-stroke" data-pencil hidden />
</div>

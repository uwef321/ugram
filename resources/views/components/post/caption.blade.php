@props(['post'])

@if ($post->caption)
    <p {{ $attributes->class('whitespace-pre-line wrap-anywhere') }}>{{ $post->caption }}</p>
@endif

@props(['title'])

<div {{ $attributes->class('max-w-md py-6') }}>
    <h2 class="text-lg font-bold">{{ $title }}</h2>
    <div class="mt-1">{{ $slot }}</div>
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>

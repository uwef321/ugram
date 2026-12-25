@props(['alert'])

@php($tag = $alert->url ? 'a' : 'div')

<{{ $tag }} @if ($alert->url) href="{{ $alert->url }}" @endif @class(['relative flex min-h-12 items-center gap-4 py-2', 'hover:bg-raised' => $alert->url])>
    @if ($alert->unread)
        <x-explore.pencil-stroke upright class="absolute inset-y-1.5 -left-3 h-[calc(100%-0.75rem)] w-1.5" />
        <span class="sr-only">New.</span>
    @endif

    <span class="min-w-0 flex-1 wrap-anywhere">
        <strong>{{ $alert->name }}</strong> {{ $alert->sentence() }}
    </span>

    <time datetime="{{ $alert->createdAt->toIso8601String() }}" title="{{ $alert->createdAt->format('j F Y, H:i') }}" class="shrink-0 text-sm tabular-nums text-muted">{{ $alert->createdAt->format('H:i') }}</time>

    <span class="w-8 shrink-0">
        @if ($alert->post)
            <img src="{{ $alert->post->imageUrl() }}" alt="" loading="lazy" class="h-10 w-8 object-cover">
        @endif
    </span>
</{{ $tag }}>

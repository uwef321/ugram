@props(['conversation', 'current' => false])

@php
    ['partner' => $partner, 'preview' => $preview, 'sentAt' => $sentAt, 'unread' => $unread] = $conversation;

    $when = match (true) {
        $sentAt->isToday() => $sentAt->format('H:i'),
        $sentAt->isYesterday() => 'Yesterday',
        $sentAt->isCurrentYear() => $sentAt->format('j M'),
        default => $sentAt->format('M Y'),
    };
@endphp

<li @if ($current) data-current-chat @endif>
    <x-message.person-link :person="$partner" :$current>
        <span class="flex items-baseline justify-between gap-3">
            <span class="truncate font-bold">{{ $partner->name }}</span>
            <time datetime="{{ $sentAt->toIso8601String() }}" class="shrink-0 text-xs text-muted" data-chat-time>{{ $when }}</time>
        </span>
        <span class="flex items-center justify-between gap-3">
            <span @class(['truncate', 'font-bold' => $unread, 'text-muted' => ! $unread]) data-chat-preview>{{ Str::limit(Str::squish($preview), 80) }}</span>
            @if ($unread)
                <x-message.unread :count="$unread" />
            @endif
        </span>
    </x-message.person-link>
</li>

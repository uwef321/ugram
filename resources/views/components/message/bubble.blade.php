@props(['message' => null, 'seen' => false])

<li
    class="group mt-5 flex flex-col items-start first:mt-0 data-joined:mt-1 data-mine:items-end"
    data-message="{{ $message['id'] ?? '' }}"
    @if ($message['mine'] ?? false) data-mine @endif
    @if ($message['joined'] ?? false) data-joined @endif
>
    <p class="mb-4 w-full border-b border-line pb-1 text-sm font-bold" data-day @if (empty($message['day'])) hidden @endif>{{ $message['day'] ?? '' }}</p>
    <span class="sr-only" data-author>{{ $message['author'] ?? '' }}</span>
    <p class="max-w-[min(85%,34rem)] whitespace-pre-wrap wrap-anywhere group-data-mine:bg-ink group-data-mine:px-3 group-data-mine:py-2 group-data-mine:text-on-accent" data-body>{{ $message['body'] ?? '' }}</p>
    <div class="flex gap-2 text-xs text-muted">
        <time class="message-time mt-1" datetime="{{ $message['sentAt'] ?? '' }}" data-time>{{ $message['time'] ?? '' }}</time>
        <span class="mt-1" data-seen @unless ($seen) hidden @endunless>Seen</span>
    </div>
</li>

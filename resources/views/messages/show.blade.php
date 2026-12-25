<x-layout :title="$partner->name">
    <x-message.shell :$conversations :$quickStarts :active="$partner">
        <x-message.header :$partner />

        <div
            class="flex min-h-0 flex-1 flex-col"
            data-chat
            @unless ($isHistory)
                data-poll-url="{{ route('messages.poll', $partner) }}"
                data-last-id="{{ $lastId }}"
            @endunless
        >
            <div role="log" tabindex="0" aria-label="Chat with {{ $partner->name }}" class="relative flex-1 overflow-y-auto overscroll-contain px-5 py-5 -outline-offset-2 sm:px-8" data-chat-log>
                @if ($olderThan)
                    <x-message.link :href="route('messages.show', [$partner, 'before' => $olderThan])" class="mb-4">Older messages</x-message.link>
                @endif

                @if (! $timeline)
                    <p class="text-muted" data-chat-empty>{{ $isHistory ? 'There is nothing older in this chat.' : "You and {$partner->name} have not written to each other yet." }}</p>
                @endif

                <ol data-chat-list>
                    @foreach ($timeline as $message)
                        <x-message.bubble :$message :seen="$message['id'] === $seenId" />
                    @endforeach
                </ol>
            </div>

            @if ($isHistory)
                <div class="border-t-2 border-line px-5 py-2 sm:px-8">
                    <x-message.link :href="route('messages.show', $partner)">Back to latest</x-message.link>
                </div>
            @else
                <x-message.composer :$partner />
            @endif

            <template data-chat-template><x-message.bubble /></template>
        </div>
    </x-message.shell>
</x-layout>

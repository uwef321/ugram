@props(['conversations', 'quickStarts', 'active' => null])

<div class="messages-scope grid h-full grid-cols-1 grid-rows-1 lg:grid-cols-[24rem_minmax(0,1fr)]">
    <section aria-label="Your chats" @class(['min-h-0 overflow-y-auto border-line pb-8 lg:border-r', 'hidden lg:block' => $active])>
        <h1 class="px-5 pt-5 pb-3 text-xl font-bold sm:px-8">Messages</h1>

        @if ($conversations->isEmpty())
            <x-message.empty :has-quick-starts="$quickStarts->isNotEmpty()" />
        @else
            <ul class="border-t border-line">
                @foreach ($conversations as $conversation)
                    <x-message.conversation :$conversation :current="$conversation['partner']->is($active)" />
                @endforeach
            </ul>
        @endif

        @if ($quickStarts->isNotEmpty())
            @if ($conversations->isNotEmpty())
                <h2 class="px-5 pt-8 pb-2 text-sm font-bold sm:px-8">Others you follow</h2>
            @endif
            <ul class="border-t border-line">
                @foreach ($quickStarts as $person)
                    <x-message.quick-start :$person :current="$person->is($active)" />
                @endforeach
            </ul>
        @endif
    </section>

    @if ($active || $conversations->isNotEmpty())
        <section aria-label="Chat" @class(['min-h-0 min-w-0 flex-col', 'flex' => $active, 'hidden lg:flex' => ! $active])>
            {{ $slot }}
        </section>
    @endif
</div>

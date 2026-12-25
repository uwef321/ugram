@props(['person'])

<section data-story-reel="{{ $person->id }}" aria-label="Story by {{ $person->name }}" hidden class="flex size-full flex-col">
    <div class="flex gap-1 px-4 pt-3" aria-hidden="true">
        @foreach ($person->stories as $story)
            <span class="h-0.5 flex-1 bg-white/35">
                <span data-story-bar class="block size-full origin-left scale-x-0 bg-white"></span>
            </span>
        @endforeach
    </div>
    <div class="px-4 py-1.5 pr-40">
        <a href="{{ route('users.show', $person) }}" class="inline-flex min-h-11 max-w-full items-center text-sm font-bold underline-offset-4 hover:underline focus-visible:outline-white">
            <span class="truncate">{{ $person->name }}</span>
        </a>
    </div>
    @foreach ($person->stories as $story)
        <x-story.slide :story="$story" :person="$person" />
    @endforeach
</section>

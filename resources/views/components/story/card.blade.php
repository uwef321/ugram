@props(['person'])

@php($isOwn = $person->is(auth()->user()))

<button type="button" data-story-open="{{ $person->id }}" class="group block w-20 cursor-pointer text-left sm:w-24">
    <span class="relative block aspect-[2/3] bg-raised">
        <img src="{{ $person->stories->last()->imageUrl() }}" alt="" class="size-full object-cover">
        @unless ($isOwn)
            <span data-story-unseen hidden>
                <x-explore.pencil-stroke class="absolute -bottom-2.5 left-0 h-1.5 w-12" />
                <span class="sr-only">New story by</span>
            </span>
        @endunless
    </span>
    <span class="mt-3 block truncate text-xs group-hover:underline">{{ $isOwn ? 'Your story' : $person->name }}</span>
</button>

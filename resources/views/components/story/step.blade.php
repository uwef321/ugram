@props(['direction'])

<button type="button" data-story-step="{{ $direction === 'next' ? 1 : -1 }}" aria-label="{{ ucfirst($direction) }} story" class="sr-only cursor-pointer items-center justify-center self-center focus-visible:outline-white sm:not-sr-only sm:flex sm:h-24 sm:w-12">
    <x-icon :name="$direction === 'next' ? 'arrow-right' : 'arrow-left'" class="size-6" />
</button>

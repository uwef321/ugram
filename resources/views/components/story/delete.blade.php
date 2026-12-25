@props(['story'])

<details class="relative">
    <summary class="flex min-h-11 cursor-pointer list-none items-center underline-offset-4 hover:underline focus-visible:outline-white [&::-webkit-details-marker]:hidden">Delete photo</summary>
    <form method="post" action="{{ route('stories.destroy', $story) }}" class="absolute bottom-full right-0 w-60 bg-ground p-4 text-ink">
        @csrf
        @method('delete')
        <p class="mb-3">This takes the photo out of your story now.</p>
        <x-button class="w-full">Delete photo</x-button>
    </form>
</details>

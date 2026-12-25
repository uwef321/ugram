@props(['post'])

<details>
    <summary class="flex min-h-11 w-fit cursor-pointer list-none items-center underline underline-offset-4 [&::-webkit-details-marker]:hidden">Delete photo</summary>
    <form method="POST" action="{{ route('posts.destroy', $post) }}" class="pb-3">
        @csrf
        @method('DELETE')
        <p>This also removes its likes and comments. It cannot be undone.</p>
        <x-button class="mt-3">Delete this photo</x-button>
    </form>
</details>

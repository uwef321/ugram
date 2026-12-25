@props(['people'])

<section aria-labelledby="suggestions-title">
    <h2 id="suggestions-title" class="font-bold">People to follow</h2>
    <ul class="mt-1">
        @foreach ($people as $person)
            <li>
                <a href="{{ route('users.show', $person) }}" class="flex min-h-11 items-center underline-offset-4 hover:underline"><span class="truncate">{{ $person->name }}</span></a>
            </li>
        @endforeach
    </ul>
    <a href="{{ route('users.index') }}" class="inline-flex min-h-11 items-center underline underline-offset-4">See everyone</a>
</section>

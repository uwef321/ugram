@props(['story', 'person'])

<div data-story-slide="{{ $story->id }}" hidden class="flex min-h-0 flex-1 flex-col">
    <img src="{{ $story->imageUrl() }}" alt="Story photo by {{ $person->name }}" loading="lazy" draggable="false" class="min-h-0 w-full flex-1 object-contain">

    <div class="flex min-h-14 items-center justify-between px-4 text-sm">
        <time datetime="{{ $story->created_at->toIso8601String() }}">{{ $story->created_at->diffForHumans() }}</time>

        @if ($person->is(auth()->user()))
            <x-story.delete :story="$story" />
        @endif
    </div>
</div>

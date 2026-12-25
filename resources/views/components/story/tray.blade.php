<section aria-label="Stories" {{ $attributes->class('min-w-0') }}>
    <ul class="story-tray -m-1 flex gap-1 overflow-x-auto p-1">
        <li>
            <x-story.add-card />
        </li>
        @foreach ($people as $person)
            <li>
                <x-story.card :person="$person" />
            </li>
        @endforeach
        @if ($people->isEmpty())
            <li class="max-w-60 pl-3 text-sm">Stories from you and the people you follow stay here for a day.</li>
        @endif
    </ul>

    <x-story.composer />

    @if ($people->isNotEmpty())
        <x-story.viewer :people="$people" />
    @endif
</section>

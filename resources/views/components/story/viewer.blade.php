@props(['people'])

<dialog data-story-viewer aria-label="Story viewer" class="m-0 h-dvh max-h-none w-screen max-w-none bg-sheet text-white backdrop:bg-sheet">
    <div class="flex h-full justify-center gap-4 sm:py-4">
        <x-story.step direction="previous" />

        <div data-story-stage class="story-stage relative h-full w-full max-w-lg">
            @foreach ($people as $person)
                <x-story.reel :person="$person" />
            @endforeach

            <div class="absolute right-1 top-5 flex text-sm">
                <button type="button" autofocus data-story-toggle class="min-h-11 min-w-16 cursor-pointer px-3 underline-offset-4 hover:underline focus-visible:outline-white">Pause</button>
                <form method="dialog">
                    <button class="min-h-11 cursor-pointer px-3 underline-offset-4 hover:underline focus-visible:outline-white">Close</button>
                </form>
            </div>
        </div>

        <x-story.step direction="next" />
    </div>
</dialog>

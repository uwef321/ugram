<div aria-hidden="true" class="grid h-44 grid-cols-3 gap-1 bg-sheet p-1 md:sticky md:top-0 md:h-dvh md:grid-cols-2 md:grid-rows-3">
    @foreach (['stairs' => 2, 'shore' => 0, 'balloon' => 1, 'citrus' => 0, 'pool' => 1, 'moon' => 2] as $scene => $step)
        <div @class(['min-h-0 min-w-0 overflow-hidden', 'max-md:hidden' => $loop->index > 2])>
            @include("auth.scenes.{$scene}")
        </div>
    @endforeach
</div>

<div class="grid min-h-0 grid-cols-4 gap-1">
    @foreach (range(0, 3) as $step)
        <div class="flex min-h-0 flex-col">
            <div class="relative min-h-0 flex-1 overflow-hidden">
                @if ($step === ($blank ?? null))
                    <div class="flex size-full items-center justify-center bg-ground text-3xl font-bold sm:text-5xl">{{ $code }}</div>
                @else
                    @include("auth.scenes.{$scene}")
                @endif
                @if ($step === ($picked ?? null))
                    <x-post.pencil-loop stroke-width="1.8" />
                @endif
            </div>
            <span class="py-0.5 pl-1 text-[0.6875rem] leading-4 text-on-accent">{{ $first + $step }}</span>
        </div>
    @endforeach
</div>

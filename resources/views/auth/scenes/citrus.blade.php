@php
    $halves = [[62, 66, '#e2851f'], [238, 62, '#b9352c'], [92, 148, '#dfb51f'], [196, 142, '#7da233']];
@endphp

<svg class="size-full" viewBox="0 0 300 200" preserveAspectRatio="xMidYMid slice">
    <path fill="#c5dbe6" d="M0 0h300v200H0z" />
    @foreach (array_slice($halves, $step) as [$x, $y, $peel])
        <g transform="translate({{ $x }} {{ $y }})">
            <circle cx="7" cy="9" r="40" fill="#86a9bb" />
            <circle r="40" fill="{{ $peel }}" />
            <circle r="36" fill="#f8eed7" />
            @foreach (range(0, 315, 45) as $angle)
                <path fill="{{ $peel }}" d="M0-4 11-29Q0-38-11-29Z" transform="rotate({{ $angle }})" />
            @endforeach
        </g>
    @endforeach
    @foreach (array_slice($halves, 0, $step) as [$x, $y, $peel])
        <path fill="none" stroke="{{ $peel }}" stroke-width="7" stroke-linecap="round" d="M{{ $x - 26 }} {{ $y }}q26 26 52 0" />
    @endforeach
</svg>

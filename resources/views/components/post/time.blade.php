@props(['at'])

<time datetime="{{ $at->toIso8601String() }}" title="{{ $at->format('j F Y, H:i') }}" {{ $attributes }}>{{ $at->diffForHumans(['options' => \Carbon\CarbonInterface::JUST_NOW]) }}</time>

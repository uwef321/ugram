@props(['user', 'size' => 'size-10'])

@if ($user->avatarUrl())
    <img data-shared="{{ route('users.show', $user) }}" src="{{ $user->avatarUrl() }}" alt="" {{ $attributes->class("{$size} object-cover") }}>
@else
    <span data-shared="{{ route('users.show', $user) }}" aria-hidden="true" {{ $attributes->class("{$size} inline-flex items-center justify-center bg-line font-bold text-ink") }}>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
@endif

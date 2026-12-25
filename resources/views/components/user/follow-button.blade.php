@props(['user'])

@unless ($user->is(auth()->user()))
    @php($following = (bool) ($user->is_followed ?? auth()->user()->isFollowing($user)))

    <form method="POST" action="{{ route('follows.toggle', $user) }}" class="shrink-0">
        @csrf
        <x-button :data-follow="$user->id" :data-following="$following ? 'true' : 'false'" {{ $attributes->class('min-w-28 border border-ink aria-disabled:opacity-60 data-[following=true]:bg-ground data-[following=true]:text-ink data-[following=true]:hover:bg-raised') }}>
            <span><span data-follow-label>{{ $following ? 'Following' : 'Follow' }}</span><span class="sr-only"> {{ $user->name }}</span></span>
        </x-button>
    </form>
@endunless

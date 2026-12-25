@props(['user', 'title'])

<x-layout :title="$title.' · '.$user->name">
    <div class="w-full max-w-2xl px-5 pt-6 sm:px-8">
        <a href="{{ route('users.show', $user) }}" class="inline-flex min-h-11 items-center underline underline-offset-4">Back to {{ $user->name }}</a>
        <h1 class="mt-2 text-3xl font-bold">{{ $title }}</h1>
        <nav aria-label="Connections" class="mb-4 mt-1 flex gap-6">
            @foreach (['users.followers' => 'Followers', 'users.following' => 'Following'] as $route => $label)
                <a href="{{ route($route, $user) }}" @if (request()->routeIs($route)) aria-current="page" @endif class="inline-flex min-h-11 items-center underline-offset-4 hover:underline aria-[current=page]:underline">{{ $label }}</a>
            @endforeach
        </nav>
        {{ $slot }}
    </div>
</x-layout>

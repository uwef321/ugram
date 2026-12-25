<x-layout :title="$user->name">
    <div class="px-5 py-8 sm:px-8">
        <x-user.header :user="$user" />
    </div>
    @if ($posts->isNotEmpty())
        <section aria-label="Photos">
            <div class="grid grid-cols-3 gap-x-1 gap-y-3 bg-sheet px-1 py-3 lg:grid-cols-4">
                @foreach ($posts as $post)
                    <x-post.tile :post="$post" />
                @endforeach
            </div>
            <div class="px-5 sm:px-8"><x-user.pager :pages="$posts" /></div>
        </section>
    @elseif ($user->is(auth()->user()))
        <x-user.empty title="You have not shared a photo yet" class="mx-5 sm:mx-8">
            Your photos will show here, newest first.
            <x-slot:action><x-button :href="route('posts.create')">Share a photo</x-button></x-slot:action>
        </x-user.empty>
    @else
        <x-user.empty title="No photos yet" class="mx-5 sm:mx-8">{{ $user->name }} has not shared a photo.</x-user.empty>
    @endif
</x-layout>

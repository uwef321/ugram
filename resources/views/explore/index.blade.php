<x-layout title="Explore">
    <header class="px-5 py-6 sm:px-8">
        <h1 class="text-2xl font-bold">Explore</h1>
        <p>Recent photos from everyone. Newer and better liked ones come first.</p>
    </header>

    @if ($posts->isEmpty())
        <x-user.empty title="No photos yet" class="px-5 sm:px-8">
            Every photo posted on Ugram shows up on this sheet.
            <x-slot:action>
                <x-button :href="route('posts.create')">Post a photo</x-button>
            </x-slot:action>
        </x-user.empty>
    @else
        <x-explore.sheet :posts="$posts" />
        <div class="px-5 sm:px-8">
            <x-user.pager :pages="$posts" />
        </div>
    @endif
</x-layout>

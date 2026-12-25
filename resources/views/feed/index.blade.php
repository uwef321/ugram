<x-layout title="Home">
    <div class="px-5 pt-6 sm:px-8">
        <h1 class="sr-only">Your feed</h1>
        @if ($posts->onFirstPage())
            <x-story.tray class="mb-8" />
        @endif
        <div class="xl:flex xl:items-start xl:justify-between xl:gap-16">
            <div class="min-w-0 flex-1">
                @if ($posts->isEmpty())
                    <x-user.empty title="No photos in your feed yet">
                        Follow people to see their photos here, along with your own.
                        <x-slot:action><x-button :href="route('users.index')">Find people</x-button></x-slot:action>
                    </x-user.empty>
                @else
                    <div class="space-y-12 sm:space-y-16" data-feed>
                        @foreach ($posts as $post)
                            <x-post.entry :post="$post" :eager="$loop->first" />
                        @endforeach
                    </div>
                    <x-post.pages :posts="$posts" class="mt-12" />
                @endif
            </div>
            @if ($people->isNotEmpty())
                <aside class="sticky top-8 hidden w-52 shrink-0 xl:block"><x-post.suggestions :people="$people" /></aside>
            @endif
        </div>
    </div>
</x-layout>

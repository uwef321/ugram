<x-layout title="Saved">
    <div class="px-5 pb-5 pt-8 sm:px-8">
        <h1 class="text-2xl font-bold">Saved</h1>
        @if ($saves->isEmpty())
            <x-user.empty title="You have not saved a photo yet">
                Press Save under a photo to keep it here. Only you can see this page.
                <x-slot:action><x-button :href="route('explore')">Look around</x-button></x-slot:action>
            </x-user.empty>
        @else
            <p class="mt-1">Only you can see these photos.</p>
        @endif
    </div>
    @if ($saves->isNotEmpty())
        <div class="grid grid-cols-3 gap-x-1 gap-y-3 bg-sheet px-1 py-3 lg:grid-cols-4">
            @foreach ($saves as $save)
                <x-post.tile :post="$save->post" />
            @endforeach
        </div>
        <div class="px-5 sm:px-8"><x-user.pager :pages="$saves" /></div>
    @endif
</x-layout>

<x-layout :title="$title" bare>
    <div class="px-5 py-4 sm:px-8"><x-logo class="inline-flex min-h-11 items-center" /></div>
    <div aria-hidden="true" class="grid h-28 bg-sheet p-1 sm:h-56 lg:h-72">
        @include('auth.strip', ['scene' => 'stairs', 'first' => 21, 'blank' => 2])
    </div>
    <div class="max-w-xl px-5 py-8 sm:px-8">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
        <p class="mt-2">{{ $message }}</p>
        <x-button :href="$href ?? url('/')" class="mt-6">{{ $action ?? 'Go to the home page' }}</x-button>
    </div>
</x-layout>

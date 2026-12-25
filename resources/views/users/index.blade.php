<x-layout title="People">
    <div class="w-full max-w-2xl px-5 pt-8 sm:px-8">
        <h1 class="text-3xl font-bold">People</h1>
        <form role="search" action="{{ route('users.index') }}" class="mb-4 mt-4 flex gap-3">
            <label for="q" class="sr-only">Name or username</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Name or username" maxlength="60" class="min-h-12 w-full min-w-0 rounded-control border border-muted bg-surface px-4 text-base placeholder:text-muted">
            <x-button class="min-h-12">Search</x-button>
        </form>
        <x-user.list :people="$people">
            @if ($search === '')
                <x-user.empty title="Nobody else is here yet">New people will show up here when they join.</x-user.empty>
            @else
                <x-user.empty title="No one found">
                    <span class="wrap-anywhere">Nobody matches “{{ $search }}”. Try part of a name or username.</span>
                    <x-slot:action><x-button :href="route('users.index')" variant="quiet">Show everyone</x-button></x-slot:action>
                </x-user.empty>
            @endif
        </x-user.list>
    </div>
</x-layout>

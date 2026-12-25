<x-layout title="Alerts">
    <div class="px-5 pt-6 sm:px-8">
        <h1 class="mb-5 text-2xl font-bold">Alerts</h1>

        @if ($alerts->isEmpty())
            <x-user.empty title="No alerts yet">
                You get one when someone follows you, or likes or comments on a photo of yours.
            </x-user.empty>
        @else
            <div class="space-y-6">
                @foreach ($days as $day => $items)
                    <x-notification.day :day="$day" :alerts="$items" />
                @endforeach
            </div>
            <x-user.pager :pages="$alerts" />
        @endif
    </div>
</x-layout>

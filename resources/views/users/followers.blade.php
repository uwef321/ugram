<x-user.connections :user="$user" title="Followers">
    <x-user.list :people="$people">
        <x-user.empty title="No followers yet">People who follow {{ $user->name }} will show up here.</x-user.empty>
    </x-user.list>
</x-user.connections>

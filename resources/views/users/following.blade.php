<x-user.connections :user="$user" title="Following">
    <x-user.list :people="$people">
        <x-user.empty title="Not following anyone yet">
            People {{ $user->name }} follows will show up here.
            <x-slot:action><x-button :href="route('users.index')">Find people</x-button></x-slot:action>
        </x-user.empty>
    </x-user.list>
</x-user.connections>

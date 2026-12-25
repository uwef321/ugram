@props(['person', 'current' => false])

<li>
    <x-message.person-link :$person :$current>
        <span class="block truncate font-bold">{{ $person->name }}</span>
        <span class="block truncate text-muted">{{ '@'.$person->username }}</span>
    </x-message.person-link>
</li>

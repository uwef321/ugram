@props(['people'])

@if ($people->isEmpty())
    {{ $slot }}
@else
    <ul>
        @foreach ($people as $person)
            <li><x-user.row :user="$person" /></li>
        @endforeach
    </ul>
    <x-user.pager :pages="$people" />
@endif

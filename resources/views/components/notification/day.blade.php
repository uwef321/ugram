@props(['day', 'alerts'])

<section class="sm:grid sm:grid-cols-[10rem_minmax(0,40rem)] sm:gap-x-6">
    <h2 class="pb-2 font-bold sm:py-3">{{ $day }}</h2>
    <ul class="divide-y divide-line border-y border-line">
        @foreach ($alerts as $alert)
            <li>
                <x-notification.item :alert="$alert" />
            </li>
        @endforeach
    </ul>
</section>

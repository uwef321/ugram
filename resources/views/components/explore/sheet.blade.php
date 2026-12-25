@props(['posts'])

<ul {{ $attributes->class('contact-sheet bg-sheet px-5 py-3 sm:px-8 sm:py-4') }}>
    @foreach ($posts as $post)
        <li class="min-w-0">
            <x-explore.frame :post="$post" />
        </li>
    @endforeach
</ul>

@props(['pages'])

@if ($pages->hasPages())
    <nav aria-label="Pages" class="mt-8 flex gap-3">
        @if ($pages->previousPageUrl())
            <x-button :href="$pages->previousPageUrl()" variant="quiet" rel="prev">Previous</x-button>
        @endif
        @if ($pages->nextPageUrl())
            <x-button :href="$pages->nextPageUrl()" variant="quiet" rel="next">Next</x-button>
        @endif
    </nav>
@endif

@props(['count'])

<span class="relative shrink-0 font-bold">
    {{ $count > 99 ? '99+' : $count }} new
    <svg class="absolute inset-x-0 -bottom-1 h-1.5 w-full text-mark" viewBox="0 0 44 6" preserveAspectRatio="none" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path d="M1 3.600C9 1.400 17 4.800 25 2.600S38 1.800 43 3.200" />
    </svg>
</span>

@props(['title'])

<x-layout :title="$title" bare>
    <div class="md:grid md:min-h-dvh md:grid-cols-[minmax(0,1fr)_minmax(22rem,1fr)] xl:grid-cols-[minmax(0,1.4fr)_minmax(28rem,1fr)]">
        @include('auth.sheet')
        <div class="flex flex-col justify-center px-5 py-8 sm:px-12">
            <div class="w-full max-w-sm">
                <x-logo class="text-4xl" />
                <p class="mt-2">Share photos with the people who follow you.</p>
                <h1 class="mt-10 text-xl font-bold">{{ $title }}</h1>
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layout>

<x-layout title="New post">
    <div class="px-5 py-8 sm:px-8">
        <h1 class="text-2xl font-bold">New post</h1>
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]" data-send-once>
            @csrf
            <x-post.picker />
            <div class="space-y-5">
                <div data-counted>
                    <x-form.field name="caption" label="Caption" type="textarea" rows="5" :maxlength="$captionLimit" />
                    <p class="mt-1 text-sm tabular-nums text-muted" data-counted-total hidden></p>
                </div>
                <x-form.field name="location" label="Location" maxlength="80" autocomplete="off" />
                <x-button>Share photo</x-button>
            </div>
        </form>
    </div>
</x-layout>

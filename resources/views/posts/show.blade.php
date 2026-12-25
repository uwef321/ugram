<x-layout :title="'Photo by '.$post->user->name">
    <article data-post class="grid gap-5 px-5 py-6 sm:px-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-10">
        <h1 class="sr-only">Photo by {{ $post->user->name }}</h1>
        <div>
            <x-post.photo :post="$post" loading="eager" />
        </div>
        <div>
            <x-user.row :user="$post->user" class="pt-0!" />
            <x-post.caption :post="$post" class="mt-2" />
            <x-post.details :post="$post" class="mt-1" />
            <x-post.actions :post="$post" class="mt-1" />
            @can('delete', $post)
                <x-post.delete :post="$post" />
            @endcan
            @include('posts.comments')
        </div>
    </article>
</x-layout>

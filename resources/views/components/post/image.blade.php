@props(['post'])

<img data-shared="{{ route('posts.show', $post) }}" src="{{ $post->imageUrl() }}" alt="{{ $post->caption ? Str::limit($post->caption, 100) : 'Photo without a caption' }}" {{ $attributes->merge(['loading' => 'lazy']) }}>

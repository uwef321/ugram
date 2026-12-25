<?php

namespace App\Actions\Posts;

use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class DeletePost
{
    public function __invoke(Post $post): void
    {
        $post->delete();

        Storage::disk('public')->delete($post->image_path);
    }
}

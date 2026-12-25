<?php

namespace App\Actions\Posts;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class QueryPosts
{
    public function __invoke(User $viewer): Builder
    {
        return Post::query()
            ->with('user')
            ->withCount(['likes', 'comments'])
            ->withExists([
                'likes as is_liked' => fn (Builder $likes) => $likes->whereBelongsTo($viewer),
                'saves as is_saved' => fn (Builder $saves) => $saves->whereBelongsTo($viewer),
            ]);
    }
}

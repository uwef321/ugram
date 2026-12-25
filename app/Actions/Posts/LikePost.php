<?php

namespace App\Actions\Posts;

use App\Models\Post;
use App\Models\User;
use App\Notifications\PostLiked;

class LikePost
{
    public function __invoke(User $user, Post $post): void
    {
        $like = $user->likes()->createOrFirst(['post_id' => $post->id]);

        if ($like->wasRecentlyCreated && $post->user->isNot($user) && ! $this->alreadyAnnounced($user, $post)) {
            $post->user->notify(new PostLiked($user, $post));
        }
    }

    private function alreadyAnnounced(User $user, Post $post): bool
    {
        return $post->user->notifications()
            ->where('type', PostLiked::class)
            ->where('data->actor_id', $user->id)
            ->where('data->post_id', $post->id)
            ->exists();
    }
}

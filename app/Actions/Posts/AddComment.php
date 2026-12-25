<?php

namespace App\Actions\Posts;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostCommented;

class AddComment
{
    private const REPEAT_WINDOW_SECONDS = 10;

    public function __invoke(User $user, Post $post, string $body): void
    {
        if ($this->isRepeat($user, $post, $body)) {
            return;
        }

        $comment = Comment::create(['user_id' => $user->id, 'post_id' => $post->id, 'body' => $body]);

        if ($post->user->isNot($user)) {
            $post->user->notify(new PostCommented($user, $post, $comment));
        }
    }

    private function isRepeat(User $user, Post $post, string $body): bool
    {
        return $post->comments()
            ->whereBelongsTo($user)
            ->where('body', $body)
            ->where('created_at', '>', now()->subSeconds(self::REPEAT_WINDOW_SECONDS))
            ->exists();
    }
}

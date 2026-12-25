<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class PostCommented extends Notification
{
    public function __construct(
        private readonly User $actor,
        private readonly Post $post,
        private readonly Comment $comment,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'actor_id' => $this->actor->id,
            'actor_name' => $this->actor->name,
            'post_id' => $this->post->id,
            'comment_id' => $this->comment->id,
            'excerpt' => Str::limit($this->comment->body, 90, '…', preserveWords: true),
        ];
    }
}

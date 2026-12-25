<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Notifications\DatabaseNotification;

readonly class Alert
{
    public function __construct(
        public string $name,
        public string $action,
        public ?string $excerpt,
        public ?string $url,
        public ?Post $post,
        public bool $photoDeleted,
        public bool $unread,
        public CarbonInterface $createdAt,
    ) {}

    public static function from(DatabaseNotification $notification, ?User $actor, ?Post $post): self
    {
        return new self(
            name: $actor->name ?? $notification->data['actor_name'] ?? 'Someone',
            action: match ($notification->type) {
                NewFollower::class => 'started following you',
                PostLiked::class => 'liked your photo',
                PostCommented::class => 'commented on your photo',
                default => 'has news for you',
            },
            excerpt: $notification->data['excerpt'] ?? null,
            url: self::destination($notification, $actor, $post),
            post: $post,
            photoDeleted: self::aboutPhoto($notification) && ! $post,
            unread: $notification->unread(),
            createdAt: $notification->created_at,
        );
    }

    public function sentence(): string
    {
        return match (true) {
            $this->excerpt !== null => "{$this->action}: “{$this->excerpt}”",
            $this->photoDeleted => "{$this->action}, which has since been deleted.",
            default => "{$this->action}.",
        };
    }

    public function day(): string
    {
        return match (true) {
            $this->createdAt->isToday() => 'Today',
            $this->createdAt->isYesterday() => 'Yesterday',
            $this->createdAt->isCurrentYear() => $this->createdAt->format('D j F'),
            default => $this->createdAt->format('j F Y'),
        };
    }

    private static function destination(DatabaseNotification $notification, ?User $actor, ?Post $post): ?string
    {
        if (self::aboutPhoto($notification)) {
            return $post ? route('posts.show', $post) : null;
        }

        return $actor ? route('users.show', $actor) : null;
    }

    private static function aboutPhoto(DatabaseNotification $notification): bool
    {
        return isset($notification->data['post_id']);
    }
}

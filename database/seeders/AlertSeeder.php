<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Notifications\NewFollower;
use App\Notifications\PostCommented;
use App\Notifications\PostLiked;
use Illuminate\Database\Seeder;
use Illuminate\Notifications\Notification;

class AlertSeeder extends Seeder
{
    private const HOURS_BETWEEN_ALERTS = 9;

    private const UNREAD = 2;

    public function run(): void
    {
        $demo = User::query()->where('username', 'demo')->firstOrFail();
        $people = User::query()->whereKeyNot($demo->id)->orderBy('id')->take(2)->get();

        $demo->posts()->with(['likes.user', 'comments.user'])->latest()->take(3)->get()
            ->flatMap(fn (Post $post) => $this->about($post))
            ->concat($people->map(fn (User $person) => new NewFollower($person)))
            ->each(fn (Notification $alert, int $index) => $this->deliver($demo, $alert, $index));
    }

    private function about(Post $post): array
    {
        $like = $post->likes->first();
        $comment = $post->comments->first();

        return array_filter([
            $comment ? new PostCommented($comment->user, $post, $comment) : null,
            $like ? new PostLiked($like->user, $post) : null,
        ]);
    }

    private function deliver(User $user, Notification $alert, int $index): void
    {
        $alert->id = fake()->uuid();
        $user->notify($alert);

        $user->notifications()->whereKey($alert->id)->update([
            'created_at' => now()->subHours(1 + $index * self::HOURS_BETWEEN_ALERTS),
            'read_at' => $index < self::UNREAD ? null : now(),
        ]);
    }
}

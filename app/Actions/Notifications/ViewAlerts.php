<?php

namespace App\Actions\Notifications;

use App\Models\Post;
use App\Models\User;
use App\Notifications\Alert;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Notifications\DatabaseNotification;

class ViewAlerts
{
    private const PER_PAGE = 30;

    public function __invoke(User $user): Paginator
    {
        $page = $user->notifications()->paginate(self::PER_PAGE);
        $notifications = $page->getCollection();

        $actors = User::query()->findMany($notifications->pluck('data.actor_id')->filter()->unique())->keyBy('id');
        $posts = Post::query()->findMany($notifications->pluck('data.post_id')->filter()->unique())->keyBy('id');

        $user->unreadNotifications()->whereKey($notifications->modelKeys())->update(['read_at' => now()]);

        return $page->through(fn (DatabaseNotification $notification) => Alert::from(
            $notification,
            $actors->get($notification->data['actor_id'] ?? null),
            $posts->get($notification->data['post_id'] ?? null),
        ));
    }
}

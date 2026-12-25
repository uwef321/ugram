<?php

namespace App\Actions\Explore;

use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class RankRecentPosts
{
    private const CANDIDATES = 240;

    private const PER_PAGE = 15;

    public function __invoke(User $viewer): LengthAwarePaginator
    {
        $ranked = Post::query()
            ->withCount('likes')
            ->withExists(['likes as is_liked' => fn ($likes) => $likes->whereBelongsTo($viewer)])
            ->latest()
            ->latest('id')
            ->limit(self::CANDIDATES)
            ->get()
            ->sortByDesc($this->score(...));

        $page = Paginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $ranked->forPage($page, self::PER_PAGE)->load('user')->values(),
            $ranked->count(),
            self::PER_PAGE,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        );
    }

    private function score(Post $post): float
    {
        $days = $post->created_at->diffInDays(now());

        return ($post->likes_count + 1) / (1 + $days);
    }
}

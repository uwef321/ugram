<?php

namespace App\Actions\Posts;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class SuggestPeople
{
    private const LIMIT = 5;

    public function __invoke(User $viewer): Collection
    {
        return User::query()
            ->whereKeyNot($viewer->id)
            ->whereDoesntHave('followers', fn (Builder $followers) => $followers->whereKey($viewer->id))
            ->withCount('followers')
            ->orderByDesc('followers_count')
            ->orderBy('id')
            ->limit(self::LIMIT)
            ->get();
    }
}

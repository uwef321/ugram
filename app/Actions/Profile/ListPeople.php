<?php

namespace App\Actions\Profile;

use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ListPeople
{
    private const PER_PAGE = 20;

    public function __invoke(Builder|BelongsToMany $people, User $viewer): Paginator
    {
        return $people
            ->withExists(['followers as is_followed' => fn (Builder $followers) => $followers->where('follower_id', $viewer->id)])
            ->simplePaginate(self::PER_PAGE)
            ->withQueryString();
    }
}

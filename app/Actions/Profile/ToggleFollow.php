<?php

namespace App\Actions\Profile;

use App\Models\User;
use App\Notifications\NewFollower;
use Illuminate\Database\UniqueConstraintViolationException;

class ToggleFollow
{
    public function __invoke(User $follower, User $followed): bool
    {
        if ($follower->following()->detach($followed)) {
            return false;
        }

        try {
            $follower->following()->attach($followed);
        } catch (UniqueConstraintViolationException) {
            return true;
        }

        $followed->notify(new NewFollower($follower));

        return true;
    }
}

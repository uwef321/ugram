<?php

namespace App\Http\Controllers;

use App\Actions\Profile\ListPeople;
use App\Actions\Profile\ToggleFollow;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowController extends Controller
{
    public function followers(Request $request, User $user, ListPeople $listPeople): View
    {
        return view('users.followers', [
            'user' => $user,
            'people' => $listPeople($user->followers()->latest('follows.id'), $request->user()),
        ]);
    }

    public function following(Request $request, User $user, ListPeople $listPeople): View
    {
        return view('users.following', [
            'user' => $user,
            'people' => $listPeople($user->following()->latest('follows.id'), $request->user()),
        ]);
    }

    public function toggle(Request $request, User $user, ToggleFollow $toggleFollow): JsonResponse|RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        $following = $toggleFollow($request->user(), $user);

        if ($request->expectsJson()) {
            return response()->json(['following' => $following, 'followers' => $user->followers()->count()]);
        }

        return back();
    }
}

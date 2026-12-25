<?php

namespace App\Http\Controllers;

use App\Actions\Profile\ListPeople;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request, ListPeople $listPeople): View
    {
        $search = $request->string('q')->trim()->ltrim('@')->limit(60, '')->toString();

        $people = User::query()
            ->whereKeyNot($request->user()->id)
            ->when($search !== '', fn ($query) => $query->whereAny(['name', 'username'], 'like', "%{$search}%"))
            ->orderBy('name')
            ->orderBy('id');

        return view('users.index', [
            'people' => $listPeople($people, $request->user()),
            'search' => $search,
        ]);
    }

    public function show(Request $request, User $user): View
    {
        $posts = $user->posts()
            ->withCount(['likes', 'comments'])
            ->withExists(['likes as is_liked' => fn ($likes) => $likes->whereBelongsTo($request->user())])
            ->latest()
            ->latest('id')
            ->simplePaginate(12);

        return view('users.show', [
            'user' => $user->loadCount(['posts', 'followers', 'following']),
            'posts' => $posts,
        ]);
    }
}

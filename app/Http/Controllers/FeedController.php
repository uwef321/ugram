<?php

namespace App\Http\Controllers;

use App\Actions\Posts\QueryPosts;
use App\Actions\Posts\SuggestPeople;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index(Request $request, QueryPosts $queryPosts, SuggestPeople $suggestPeople): View
    {
        $user = $request->user();

        $posts = $queryPosts($user)
            ->where(fn ($query) => $query
                ->whereBelongsTo($user)
                ->orWhereIn('user_id', $user->following()->select('users.id')))
            ->latest()
            ->latest('id')
            ->cursorPaginate(6);

        return view('feed.index', ['posts' => $posts, 'people' => $suggestPeople($user)]);
    }
}

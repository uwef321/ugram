<?php

namespace App\Http\Controllers;

use App\Actions\Explore\RankRecentPosts;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request, RankRecentPosts $rankRecentPosts): View
    {
        $posts = $rankRecentPosts($request->user());

        abort_if($posts->isEmpty() && $posts->currentPage() > 1, 404);

        return view('explore.index', ['posts' => $posts]);
    }
}

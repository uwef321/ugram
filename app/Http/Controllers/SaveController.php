<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SaveController extends Controller
{
    public function index(Request $request): View
    {
        $likedByMe = fn (Builder $likes) => $likes->whereBelongsTo($request->user());

        return view('saves.index', [
            'saves' => $request->user()->saves()
                ->with(['post' => fn (BelongsTo $post) => $post
                    ->withCount(['likes', 'comments'])
                    ->withExists(['likes as is_liked' => $likedByMe])])
                ->latest('id')
                ->simplePaginate(24),
        ]);
    }

    public function toggle(Request $request, Post $post): JsonResponse|RedirectResponse
    {
        $saves = $request->user()->saves()->whereBelongsTo($post);
        $saved = $request->boolean('saved', $saves->doesntExist());

        $saved ? $request->user()->saves()->createOrFirst(['post_id' => $post->id]) : $saves->delete();

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved]);
        }

        return back();
    }
}

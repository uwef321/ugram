<?php

namespace App\Http\Controllers;

use App\Actions\Posts\LikePost;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Post $post, LikePost $likePost): JsonResponse|RedirectResponse
    {
        $likes = $request->user()->likes()->whereBelongsTo($post);
        $liked = $request->boolean('liked', $likes->doesntExist());

        $liked ? $likePost($request->user(), $post) : $likes->delete();

        if ($request->expectsJson()) {
            return response()->json(['liked' => $liked, 'likes' => $post->likes()->count()]);
        }

        return back();
    }
}

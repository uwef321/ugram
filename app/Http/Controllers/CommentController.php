<?php

namespace App\Http\Controllers;

use App\Actions\Posts\AddComment;
use App\Http\Requests\Posts\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post, AddComment $addComment): JsonResponse|RedirectResponse
    {
        $addComment($request->user(), $post, $request->validated('body'));

        if ($request->expectsJson()) {
            return response()->json(['comments' => $post->comments()->count()], 201);
        }

        return redirect()->to(route('posts.show', $post).'#comments');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return redirect()->to(route('posts.show', $comment->post_id).'#comments')->with('status', 'Comment deleted.');
    }
}

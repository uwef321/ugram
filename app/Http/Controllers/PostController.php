<?php

namespace App\Http\Controllers;

use App\Actions\Posts\DeletePost;
use App\Actions\Posts\QueryPosts;
use App\Http\Requests\Posts\StorePostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function create(): View
    {
        return view('posts.create', ['captionLimit' => StorePostRequest::CAPTION_LIMIT]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = $request->user()->posts()->create([
            ...$request->safe()->only(['caption', 'location']),
            'image_path' => $request->file('image')->store('posts', 'public'),
        ]);

        return to_route('posts.show', $post)->with('status', 'Your photo is up.');
    }

    public function show(Request $request, Post $post, QueryPosts $queryPosts): View
    {
        $comments = $post->comments()->with('user')->latest()->latest('id')->simplePaginate(20)->fragment('comments');
        $comments->getCollection()->each->setRelation('post', $post);

        return view('posts.show', [
            'post' => $queryPosts($request->user())->findOrFail($post->id),
            'comments' => $comments,
        ]);
    }

    public function destroy(Request $request, Post $post, DeletePost $deletePost): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $deletePost($post);

        return to_route('users.show', $request->user())->with('status', 'Photo deleted.');
    }
}

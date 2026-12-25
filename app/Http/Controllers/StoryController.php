<?php

namespace App\Http\Controllers;

use App\Http\Requests\Stories\StoreStoryRequest;
use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoryController extends Controller
{
    public function store(StoreStoryRequest $request): RedirectResponse
    {
        $request->user()->stories()->create([
            'image_path' => $request->file('image')->store('stories', 'public'),
            'expires_at' => now()->addDay(),
        ]);

        return back()->with('status', 'Your story is up for 24 hours.');
    }

    public function destroy(Request $request, Story $story): RedirectResponse
    {
        abort_unless($story->user()->is($request->user()), 403);

        $story->delete();
        Storage::disk('public')->delete($story->image_path);

        return back()->with('status', 'Story deleted.');
    }
}

<?php

namespace Tests\Feature\Posts;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_posts_come_with_photos_likes_and_comments(): void
    {
        Storage::fake('public');
        User::factory(4)->create();

        $this->seed(PostSeeder::class);

        $posts = Post::query()->withCount(['likes', 'comments'])->get();
        $this->assertCount(count(File::json(resource_path('seed/posts.json'))), $posts);

        foreach ($posts as $post) {
            Storage::disk('public')->assertExists($post->image_path);
            $this->assertGreaterThan(0, $post->likes_count);
            $this->assertGreaterThan(0, $post->comments_count);
        }
    }

    public function test_likes_are_repeatable_and_the_demo_user_likes_one_post_in_six(): void
    {
        Storage::fake('public');
        $demo = User::factory(8)->create()->first();

        $this->seed(PostSeeder::class);
        $first = $this->likesByCaption();
        $liked = $demo->likes()->count();

        Post::query()->delete();
        $this->seed(PostSeeder::class);

        $this->assertSame($first, $this->likesByCaption());
        $this->assertSame((int) ceil(count($first) / 6), $liked);
    }

    private function likesByCaption(): array
    {
        return Post::query()->with('likes')->orderBy('id')->get()
            ->mapWithKeys(fn (Post $post) => [$post->caption => $post->likes->pluck('user_id')->sort()->values()->all()])
            ->all();
    }
}

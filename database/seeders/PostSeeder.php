<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File as Files;
use Illuminate\Support\Facades\Storage;

class PostSeeder extends Seeder
{
    private const HOURS_BETWEEN_POSTS = 7;

    private const POSTS_PER_SAVE = 3;

    private const POSTS_PER_DEMO_LIKE = 6;

    public function run(): void
    {
        $people = User::query()->orderBy('id')->get();
        $demo = $people->first();

        foreach (Files::json(resource_path('seed/posts.json')) as $index => $entry) {
            $author = $people[($index + 1) % $people->count()];
            $others = $this->startingAt($index, $people->except([$author->id, $demo->id]));

            $post = $this->publish($author, $entry, $index);
            $this->like($post, $others->take(1 + $index * 5 % $others->count()));
            $this->comment($post, $others, $entry['comments']);

            if (isset($entry['reply'])) {
                $this->comment($post, collect([$author]), [count($entry['comments']) => $entry['reply']]);
            }

            if ($index % self::POSTS_PER_DEMO_LIKE === 0) {
                $this->like($post, collect([$demo]));
            }

            if ($index % self::POSTS_PER_SAVE === 0) {
                $post->saves()->create(['user_id' => $demo->id]);
            }
        }
    }

    private function startingAt(int $index, Collection $people): Collection
    {
        $offset = $index % $people->count();

        return $people->skip($offset)->concat($people->take($offset))->values();
    }

    private function publish(User $author, array $entry, int $index): Post
    {
        return Post::factory()->for($author)->create([
            'image_path' => Storage::disk('public')->putFileAs(
                'posts',
                new File(resource_path("seed/photos/{$entry['photo']}.jpg")),
                "{$entry['photo']}.jpg",
            ),
            'caption' => $entry['caption'],
            'location' => $entry['location'],
            'created_at' => now()->subHours(1 + $index * self::HOURS_BETWEEN_POSTS),
        ]);
    }

    private function like(Post $post, Collection $people): void
    {
        $post->likes()->createMany($people->map(fn (User $fan) => ['user_id' => $fan->id]));
    }

    private function comment(Post $post, Collection $people, array $bodies): void
    {
        foreach ($bodies as $index => $body) {
            $post->comments()->create([
                'user_id' => $people[$index % $people->count()]->id,
                'body' => $body,
                'created_at' => $post->created_at->addMinutes(12 + $index * 17),
            ]);
        }
    }
}

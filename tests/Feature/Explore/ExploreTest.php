<?php

namespace Tests\Feature\Explore;

use App\Models\Post;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExploreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create());
    }

    public function test_guests_are_sent_to_log_in(): void
    {
        auth()->logout();

        $this->get(route('explore'))->assertRedirect(route('login'));
    }

    public function test_an_empty_sheet_offers_to_post(): void
    {
        $this->get(route('explore'))->assertOk()->assertSee('No photos yet');
    }

    public function test_photos_are_ranked_by_likes_and_freshness(): void
    {
        $old = $this->share('Old and liked once', now()->subDays(20), 1);
        $fresh = $this->share('Fresh without likes', now()->subHour());
        $popular = $this->share('Popular yesterday', now()->subDay(), 5);

        $this->assertSame(
            [$popular->id, $fresh->id, $old->id],
            $this->get(route('explore'))->assertOk()->viewData('posts')->pluck('id')->all(),
        );
    }

    public function test_the_sheet_is_split_into_pages(): void
    {
        foreach (range(1, 17) as $number) {
            $this->share("Photo {$number}", now()->subHours($number));
        }

        $first = $this->get(route('explore'))->assertOk()->viewData('posts');
        $second = $this->get(route('explore', ['page' => 2]))->assertOk()->viewData('posts');

        $this->assertCount(15, $first);
        $this->assertCount(2, $second);
        $this->assertEmpty($first->pluck('id')->intersect($second->pluck('id')));
        $this->get(route('explore', ['page' => 3]))->assertNotFound();
    }

    public function test_only_photos_the_viewer_liked_are_circled(): void
    {
        $liked = $this->share('Liked by the viewer', now(), 1);
        $this->share('Liked by someone else', now(), 1);
        $liked->likes()->forceCreate(['user_id' => auth()->id()]);

        $page = $this->get(route('explore'))->assertOk();

        $this->assertSame(1, substr_count($page->getContent(), 'Liked by you.'));
    }

    private function share(string $caption, CarbonInterface $postedAt, int $likes = 0): Post
    {
        $post = User::factory()->create()->posts()->make(['image_path' => 'posts/photo.jpg', 'caption' => $caption]);
        $post->forceFill(['created_at' => $postedAt])->save();

        User::factory($likes)->create()->each(
            fn (User $fan) => $post->likes()->forceCreate(['user_id' => $fan->id]),
        );

        return $post;
    }
}

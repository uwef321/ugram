<?php

namespace Tests\Feature\Posts;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FeedTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->me = User::factory()->create();
        $this->actingAs($this->me);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        auth()->logout();

        $this->get(route('feed'))->assertRedirect(route('login'));
    }

    public function test_feed_shows_own_and_followed_posts_newest_first(): void
    {
        $friend = User::factory()->create();
        $this->me->following()->attach($friend);

        Post::factory()->for($friend)->create(['caption' => 'From a friend', 'created_at' => now()->subHour()]);
        Post::factory()->for($this->me)->create(['caption' => 'From me']);
        Post::factory()->create(['caption' => 'From a stranger']);

        $this->get(route('feed'))
            ->assertOk()
            ->assertSeeInOrder(['From me', 'From a friend'])
            ->assertDontSee('From a stranger');
    }

    public function test_more_link_leads_through_every_post_once(): void
    {
        $posts = Post::factory(8)->for($this->me)->create(['created_at' => now()]);

        $first = $this->get(route('feed'))->assertSee('Show older photos')->viewData('posts');
        $second = $this->get($first->nextPageUrl())
            ->assertOk()
            ->assertDontSee('Show older photos')
            ->assertSee('Back to the newest')
            ->viewData('posts');

        $this->assertEqualsCanonicalizing(
            $posts->modelKeys(),
            [...$first->pluck('id'), ...$second->pluck('id')],
        );
    }

    public function test_empty_feed_points_to_people(): void
    {
        $this->get(route('feed'))->assertOk()->assertSee('No photos in your feed yet')->assertSee(route('users.index'));
    }

    public function test_suggestions_leave_out_me_and_people_i_follow(): void
    {
        [$followed, $stranger] = User::factory(2)->create();
        $this->me->following()->attach($followed);

        $people = $this->get(route('feed'))->viewData('people');

        $this->assertSame([$stranger->id], $people->modelKeys());
    }

    public function test_query_count_does_not_grow_with_the_feed(): void
    {
        $this->me->following()->attach($this->authorOfPost());
        $few = $this->countFeedQueries();

        foreach (range(1, 4) as $ignored) {
            $this->me->following()->attach($this->authorOfPost());
        }

        $this->assertSame($few, $this->countFeedQueries());
    }

    private function authorOfPost(): User
    {
        return Post::factory()->create()->user;
    }

    private function countFeedQueries(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('feed'))->assertOk();

        return count(DB::getQueryLog());
    }
}

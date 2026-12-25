<?php

namespace Tests\Feature\Explore;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewFollower;
use App\Notifications\PostCommented;
use App\Notifications\PostLiked;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $actor;

    private Post $post;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->user = User::factory()->create();
        $this->actor = User::factory()->create(['name' => 'Ada Quill']);
        $this->post = $this->user->posts()->create(['image_path' => 'posts/photo.jpg']);
    }

    public function test_guests_are_sent_to_log_in(): void
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }

    public function test_the_page_explains_itself_when_empty(): void
    {
        $this->actingAs($this->user)->get(route('notifications.index'))->assertOk()->assertSee('No alerts yet');
    }

    public function test_each_kind_of_alert_is_shown(): void
    {
        $this->sendAll();

        $this->actingAs($this->user)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Ada Quill')
            ->assertSee('started following you')
            ->assertSee('liked your photo')
            ->assertSee('commented on your photo')
            ->assertSee('Lovely light')
            ->assertSee(route('posts.show', $this->post))
            ->assertSee(route('users.show', $this->actor));
    }

    public function test_alerts_are_grouped_by_day(): void
    {
        $this->travel(-1)->days();
        $this->user->notify(new NewFollower($this->actor));
        $this->travelBack();
        $this->user->notify(new PostLiked($this->actor, $this->post));

        $this->actingAs($this->user)->get(route('notifications.index'))
            ->assertSeeInOrder(['Today', 'liked your photo', 'Yesterday', 'started following you']);
    }

    public function test_alerts_are_new_once_and_then_read(): void
    {
        $this->user->notify(new NewFollower($this->actor));
        $this->actingAs($this->user);

        $this->assertTrue($this->get(route('notifications.index'))->viewData('alerts')->first()->unread);
        $this->assertSame(0, $this->user->unreadNotifications()->count());
        $this->assertFalse($this->get(route('notifications.index'))->viewData('alerts')->first()->unread);
    }

    public function test_a_deleted_post_does_not_break_the_page(): void
    {
        $this->sendAll();
        $this->post->delete();

        $this->actingAs($this->user)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('which has since been deleted');
    }

    public function test_a_deleted_person_does_not_break_the_page(): void
    {
        $this->sendAll();
        $this->actor->delete();

        $this->actingAs($this->user)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Ada Quill');
    }

    public function test_the_query_count_does_not_grow_with_alerts(): void
    {
        $this->actingAs($this->user);
        $this->sendAll();
        $few = $this->countQueries();

        foreach (range(1, 5) as $ignored) {
            $this->user->notify(new NewFollower(User::factory()->create()));
        }

        $this->assertSame($few, $this->countQueries());
    }

    private function countQueries(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('notifications.index'))->assertOk();

        return count(DB::getQueryLog());
    }

    private function sendAll(): void
    {
        $comment = Comment::create([
            'user_id' => $this->actor->id,
            'post_id' => $this->post->id,
            'body' => 'Lovely light',
        ]);

        $this->user->notify(new NewFollower($this->actor));
        $this->user->notify(new PostLiked($this->actor, $this->post));
        $this->user->notify(new PostCommented($this->actor, $this->post, $comment));
    }
}

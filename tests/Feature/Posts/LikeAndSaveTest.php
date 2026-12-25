<?php

namespace Tests\Feature\Posts;

use App\Models\Post;
use App\Models\User;
use App\Notifications\PostLiked;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeAndSaveTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    private Post $post;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->me = User::factory()->create();
        $this->post = Post::factory()->create();
        $this->actingAs($this->me);
    }

    public function test_like_toggles_and_answers_with_the_total(): void
    {
        User::factory()->create()->likes()->create(['post_id' => $this->post->id]);

        $this->postJson(route('likes.toggle', $this->post))->assertOk()->assertExactJson(['liked' => true, 'likes' => 2]);
        $this->postJson(route('likes.toggle', $this->post))->assertOk()->assertExactJson(['liked' => false, 'likes' => 1]);
    }

    public function test_save_toggles(): void
    {
        $this->postJson(route('saves.toggle', $this->post))->assertOk()->assertExactJson(['saved' => true]);
        $this->postJson(route('saves.toggle', $this->post))->assertOk()->assertExactJson(['saved' => false]);
        $this->assertDatabaseEmpty('saves');
    }

    public function test_sending_the_same_choice_twice_keeps_it(): void
    {
        foreach (range(1, 2) as $ignored) {
            $this->postJson(route('likes.toggle', $this->post), ['liked' => 1])->assertExactJson(['liked' => true, 'likes' => 1]);
            $this->postJson(route('saves.toggle', $this->post), ['saved' => 1])->assertExactJson(['saved' => true]);
        }

        $this->assertDatabaseCount('likes', 1);
        $this->assertDatabaseCount('saves', 1);
    }

    public function test_plain_forms_return_to_the_page(): void
    {
        $page = route('posts.show', $this->post);

        $this->from($page)->post(route('likes.toggle', $this->post))->assertRedirect($page);
        $this->from($page)->post(route('saves.toggle', $this->post))->assertRedirect($page);
    }

    public function test_owner_hears_about_a_like_once(): void
    {
        foreach (range(1, 3) as $ignored) {
            $this->postJson(route('likes.toggle', $this->post));
        }

        $this->assertSame(1, $this->post->user->notifications()->where('type', PostLiked::class)->count());
    }

    public function test_liking_my_own_post_stays_quiet(): void
    {
        $this->postJson(route('likes.toggle', Post::factory()->for($this->me)->create()));

        $this->assertDatabaseEmpty('notifications');
    }

    public function test_saved_page_shows_only_my_saves_with_the_latest_first(): void
    {
        $later = Post::factory()->create(['caption' => 'Saved later']);
        $this->post->update(['caption' => 'Saved first']);
        $this->me->saves()->create(['post_id' => $this->post->id]);
        $this->me->saves()->create(['post_id' => $later->id]);

        $hidden = Post::factory()->create(['caption' => 'Saved by someone else']);
        $hidden->user->saves()->create(['post_id' => $hidden->id]);

        $this->get(route('saves.index'))
            ->assertOk()
            ->assertSeeInOrder(['Saved later', 'Saved first'])
            ->assertDontSee('Saved by someone else');
    }

    public function test_saved_page_has_an_empty_state(): void
    {
        $this->get(route('saves.index'))->assertOk()->assertSee('You have not saved a photo yet');
    }
}

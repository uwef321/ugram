<?php

namespace Tests\Feature\Posts;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostCommented;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    private Post $post;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Notification::fake();
        $this->me = User::factory()->create();
        $this->post = Post::factory()->create();
        $this->actingAs($this->me);
    }

    public function test_comment_appears_escaped_and_the_owner_is_told(): void
    {
        $this->post(route('comments.store', $this->post), ['body' => '<b>Lovely</b>'])
            ->assertRedirect(route('posts.show', $this->post).'#comments');

        $this->get(route('posts.show', $this->post))->assertSee('<b>Lovely</b>')->assertDontSee('<b>Lovely</b>', false);
        Notification::assertSentToTimes($this->post->user, PostCommented::class, 1);
    }

    public function test_json_answer_carries_the_total(): void
    {
        $this->postJson(route('comments.store', $this->post), ['body' => 'Lovely'])
            ->assertCreated()
            ->assertExactJson(['comments' => 1]);
    }

    public function test_the_same_comment_sent_twice_counts_once(): void
    {
        foreach (range(1, 2) as $ignored) {
            $this->postJson(route('comments.store', $this->post), ['body' => 'Lovely'])->assertExactJson(['comments' => 1]);
        }

        Notification::assertSentToTimes($this->post->user, PostCommented::class, 1);

        $this->travel(1)->minutes();
        $this->postJson(route('comments.store', $this->post), ['body' => 'Lovely'])->assertExactJson(['comments' => 2]);
    }

    public function test_blank_and_long_comments_are_rejected(): void
    {
        foreach (['', '   ', str_repeat('a', 1001), ['list']] as $body) {
            $this->postJson(route('comments.store', $this->post), ['body' => $body])->assertJsonValidationErrorFor('body');
        }

        $this->assertDatabaseEmpty('comments');
    }

    public function test_commenting_on_my_own_post_stays_quiet(): void
    {
        $this->post(route('comments.store', Post::factory()->for($this->me)->create()), ['body' => 'Mine']);

        Notification::assertNothingSent();
    }

    public function test_author_and_post_owner_can_delete_a_comment(): void
    {
        foreach ([$this->me, $this->post->user] as $person) {
            $comment = $this->commentBy($this->me);

            $this->actingAs($person)->delete(route('comments.destroy', $comment))->assertRedirect();
            $this->assertModelMissing($comment);
        }
    }

    public function test_others_cannot_delete_a_comment(): void
    {
        $comment = $this->commentBy(User::factory()->create());

        $this->delete(route('comments.destroy', $comment))->assertForbidden();
        $this->assertModelExists($comment);
    }

    private function commentBy(User $user): Comment
    {
        return Comment::create(['user_id' => $user->id, 'post_id' => $this->post->id, 'body' => 'Hello']);
    }
}

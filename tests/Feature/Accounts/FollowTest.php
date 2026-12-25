<?php

namespace Tests\Feature\Accounts;

use App\Models\User;
use App\Notifications\NewFollower;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FollowTest extends TestCase
{
    use RefreshDatabase;

    private User $mia;

    private User $leo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Notification::fake();
        $this->mia = User::factory()->create(['name' => 'Mia Holm']);
        $this->leo = User::factory()->create(['name' => 'Leo Kern']);
        $this->actingAs($this->mia);
    }

    public function test_following_toggles_and_only_notifies_when_created(): void
    {
        $this->postJson(route('follows.toggle', $this->leo))
            ->assertExactJson(['following' => true, 'followers' => 1]);

        Notification::assertSentToTimes($this->leo, NewFollower::class, 1);

        $this->postJson(route('follows.toggle', $this->leo))
            ->assertExactJson(['following' => false, 'followers' => 0]);

        Notification::assertSentToTimes($this->leo, NewFollower::class, 1);
    }

    public function test_a_form_submission_returns_to_the_previous_page(): void
    {
        $this->from(route('users.show', $this->leo))
            ->post(route('follows.toggle', $this->leo))
            ->assertRedirect(route('users.show', $this->leo));

        $this->assertTrue($this->mia->isFollowing($this->leo));
    }

    public function test_nobody_can_follow_themselves(): void
    {
        $this->postJson(route('follows.toggle', $this->mia))->assertForbidden();

        $this->assertDatabaseEmpty('follows');
        Notification::assertNothingSent();
    }

    public function test_guests_cannot_follow(): void
    {
        auth()->logout();

        $this->postJson(route('follows.toggle', $this->leo))->assertUnauthorized();
    }

    public function test_follow_lists_show_the_right_people_and_state(): void
    {
        $this->mia->following()->attach($this->leo);

        $this->get(route('users.following', $this->mia))->assertOk()->assertSee('Leo Kern')->assertSee('data-following="true"', false);
        $this->get(route('users.followers', $this->leo))->assertOk()->assertSee('Mia Holm');
        $this->get(route('users.followers', $this->mia))->assertOk()->assertSee('No followers yet');
        $this->get(route('users.following', $this->leo))->assertOk()->assertSee('Not following anyone yet');
    }
}

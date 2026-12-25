<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    private User $ana;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        [$this->me, $this->ana] = User::factory(2)->create();
    }

    public function test_opening_a_chat_shows_it_and_marks_only_received_messages_read(): void
    {
        $received = $this->send($this->ana, $this->me, 'Hello there');
        $sent = $this->send($this->me, $this->ana, 'Hi Ana');

        $this->actingAs($this->me)->get(route('messages.show', $this->ana))
            ->assertOk()
            ->assertSeeInOrder(['Today', 'Hello there', 'Hi Ana']);

        $this->assertNotNull($received->refresh()->read_at);
        $this->assertNull($sent->refresh()->read_at);
    }

    public function test_nobody_can_read_a_chat_between_two_other_people(): void
    {
        $message = $this->send($this->me, $this->ana, 'Just for Ana');
        $outsider = User::factory()->create();
        $this->actingAs($outsider);

        foreach ([$this->me, $this->ana] as $person) {
            $this->get(route('messages.show', $person))->assertOk()->assertDontSee('Just for Ana');
            $this->getJson(route('messages.poll', [$person, 'after' => 0]))
                ->assertOk()
                ->assertExactJson(['messages' => [], 'seen' => null]);
        }

        $this->assertNull($message->refresh()->read_at);
    }

    public function test_guests_cannot_reach_a_chat(): void
    {
        $this->get(route('messages.show', $this->ana))->assertRedirect(route('login'));
        $this->getJson(route('messages.poll', $this->ana))->assertUnauthorized();
        $this->postJson(route('messages.store', $this->ana), ['body' => 'Hi'])->assertUnauthorized();
    }

    public function test_messaging_yourself_is_not_found(): void
    {
        $this->actingAs($this->me);

        $this->get(route('messages.show', $this->me))->assertNotFound();
        $this->get(route('messages.poll', $this->me))->assertNotFound();
        $this->post(route('messages.store', $this->me), ['body' => 'Hi me'])->assertNotFound();
        $this->assertDatabaseEmpty('messages');
    }

    public function test_latest_fifty_are_loaded_with_a_link_to_older_ones(): void
    {
        $messages = collect(range(1, 60))->map(fn (int $number) => $this->send($this->ana, $this->me, "Note {$number}"));
        $this->actingAs($this->me);

        $latest = $this->get(route('messages.show', $this->ana));
        $this->assertSame($messages->slice(10)->pluck('id')->all(), array_column($latest->viewData('timeline'), 'id'));

        $olderUrl = route('messages.show', [$this->ana, 'before' => $messages[10]->id]);
        $latest->assertSee($olderUrl);

        $older = $this->get($olderUrl)->assertSee('Back to latest')->assertDontSee('Older messages');
        $this->assertSame($messages->take(10)->pluck('id')->all(), array_column($older->viewData('timeline'), 'id'));
    }

    public function test_messages_are_grouped_by_sender_and_split_by_day(): void
    {
        $this->travelTo(now()->setTime(12, 0));
        $this->send($this->ana, $this->me, 'Yesterday', minutesAgo: 1440);
        $this->send($this->ana, $this->me, 'Opens today', minutesAgo: 30);
        $this->send($this->ana, $this->me, 'Joined', minutesAgo: 29);
        $this->send($this->ana, $this->me, 'Much later', minutesAgo: 10);
        $this->send($this->me, $this->ana, 'Reply', minutesAgo: 9);

        $timeline = $this->actingAs($this->me)->get(route('messages.show', $this->ana))->viewData('timeline');

        $this->assertSame(['Yesterday', 'Today', null, null, null], array_column($timeline, 'day'));
        $this->assertSame([false, false, true, false, false], array_column($timeline, 'joined'));
    }

    public function test_seen_marker_sits_on_the_last_read_message(): void
    {
        $this->send($this->me, $this->ana, 'Read');
        $lastRead = $this->send($this->me, $this->ana, 'Also read');
        $this->actingAs($this->ana)->get(route('messages.show', $this->me));
        $this->send($this->me, $this->ana, 'Not read yet');

        $response = $this->actingAs($this->me)->get(route('messages.show', $this->ana));

        $this->assertSame($lastRead->id, $response->viewData('seenId'));
    }

    public function test_message_text_is_escaped(): void
    {
        $this->send($this->ana, $this->me, '<script>alert(1)</script>');

        $this->actingAs($this->me)->get(route('messages.show', $this->ana))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('<script>alert(1)</script>');
    }

    private function send(User $from, User $to, string $body, int $minutesAgo = 0): Message
    {
        return Message::forceCreate([
            'sender_id' => $from->id,
            'recipient_id' => $to->id,
            'body' => $body,
            'created_at' => now()->subMinutes($minutesAgo),
        ]);
    }
}

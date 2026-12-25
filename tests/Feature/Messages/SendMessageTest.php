<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SendMessageTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    private User $ana;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        [$this->me, $this->ana] = User::factory(2)->create();
        $this->actingAs($this->me);
    }

    public function test_plain_form_sends_trimmed_text_and_returns_to_the_chat(): void
    {
        $this->post(route('messages.store', $this->ana), ['body' => "  Hello\r\nAna  "])
            ->assertRedirect(route('messages.show', $this->ana));

        $this->assertDatabaseHas('messages', [
            'sender_id' => $this->me->id,
            'recipient_id' => $this->ana->id,
            'body' => "Hello\nAna",
            'read_at' => null,
        ]);
    }

    public function test_fetch_send_answers_with_the_new_id(): void
    {
        $this->postJson(route('messages.store', $this->ana), ['body' => 'Hello'])
            ->assertCreated()
            ->assertExactJson(['id' => Message::sole()->id]);
    }

    public function test_blank_and_oversized_messages_are_rejected(): void
    {
        foreach (['', "  \n ", str_repeat('a', 2001), ['list']] as $body) {
            $this->postJson(route('messages.store', $this->ana), ['body' => $body])
                ->assertJsonValidationErrorFor('body');
        }

        $this->assertDatabaseEmpty('messages');
    }

    public function test_line_breaks_count_once_towards_the_limit(): void
    {
        $body = str_repeat('a', 999)."\r\n".str_repeat('b', 1000);

        $this->postJson(route('messages.store', $this->ana), ['body' => $body])->assertCreated();
    }

    public function test_failed_plain_send_keeps_the_text(): void
    {
        $body = str_repeat('long ', 500);

        $this->from(route('messages.show', $this->ana))
            ->followingRedirects()
            ->post(route('messages.store', $this->ana), ['body' => $body])
            ->assertSee(trim($body))
            ->assertSee('Keep it under 2000 characters.');
    }

    public function test_poll_returns_only_newer_messages_and_marks_them_read(): void
    {
        $old = $this->receive('Old');
        $new = $this->receive('New');

        $this->getJson(route('messages.poll', [$this->ana, 'after' => $old->id]))
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.id', $new->id)
            ->assertJsonPath('messages.0.body', 'New')
            ->assertJsonPath('messages.0.mine', false)
            ->assertJsonPath('messages.0.joined', true)
            ->assertJsonPath('messages.0.day', null);

        $this->assertNotNull($new->refresh()->read_at);

        $this->getJson(route('messages.poll', [$this->ana, 'after' => $new->id]))->assertJsonCount(0, 'messages');
    }

    public function test_poll_reports_the_last_seen_message(): void
    {
        $sent = Message::create([
            'sender_id' => $this->me->id,
            'recipient_id' => $this->ana->id,
            'body' => 'Seen',
            'read_at' => now(),
        ]);

        $this->getJson(route('messages.poll', [$this->ana, 'after' => $sent->id]))->assertJsonPath('seen', $sent->id);
    }

    private function receive(string $body): Message
    {
        return Message::create([
            'sender_id' => $this->ana->id,
            'recipient_id' => $this->me->id,
            'body' => $body,
        ]);
    }
}

<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('messages.index'))->assertRedirect(route('login'));
    }

    public function test_chats_are_listed_newest_first_with_last_message_and_unread_count(): void
    {
        [$me, $ana, $ben] = User::factory(3)->create();
        $this->send($ana, $me, 'First from Ana');
        $this->send($ana, $me, 'Second from Ana');
        $this->send($me, $ben, 'Hello Ben');

        $response = $this->actingAs($me)->get(route('messages.index'))
            ->assertOk()
            ->assertSeeInOrder(['You: Hello Ben', 'Second from Ana'])
            ->assertDontSee('First from Ana');

        $conversations = $response->viewData('conversations');
        $this->assertSame([$ben->id, $ana->id], $conversations->pluck('partner.id')->all());
        $this->assertSame([0, 2], $conversations->pluck('unread')->all());
    }

    public function test_chats_between_other_people_are_not_listed(): void
    {
        [$me, $ana, $ben] = User::factory(3)->create();
        $this->send($ana, $ben, 'Private plans');

        $this->actingAs($me)->get(route('messages.index'))
            ->assertDontSee('Private plans')
            ->assertSee('You have no chats yet');
    }

    public function test_followed_people_without_a_chat_are_quick_starts(): void
    {
        [$me, $ana, $ben, $stranger] = User::factory(4)->create();
        $me->following()->attach([$ana->id, $ben->id]);
        $this->send($ana, $me, 'Hi');

        $quickStarts = $this->actingAs($me)->get(route('messages.index'))->viewData('quickStarts');

        $this->assertSame([$ben->id], $quickStarts->modelKeys());
    }

    public function test_query_count_does_not_grow_with_the_number_of_chats(): void
    {
        $me = User::factory()->create();
        $this->send(User::factory()->create(), $me, 'Hi');
        $single = $this->countInboxQueries($me);

        User::factory(6)->create()->each(fn (User $person) => $this->send($person, $me, 'Hi'));

        $this->assertSame($single, $this->countInboxQueries($me));
    }

    public function test_seeder_creates_chats_with_unread_messages_for_the_demo_user(): void
    {
        $this->seed(DatabaseSeeder::class);
        $demo = User::firstWhere('username', 'demo');

        $conversations = $this->actingAs($demo)->get(route('messages.index'))->viewData('conversations');

        $this->assertSame([2, 0, 1], $conversations->pluck('unread')->all());
    }

    private function countInboxQueries(User $user): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($user)->get(route('messages.index'))->assertOk();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }

    private function send(User $from, User $to, string $body): Message
    {
        return Message::create(['sender_id' => $from->id, 'recipient_id' => $to->id, 'body' => $body]);
    }
}

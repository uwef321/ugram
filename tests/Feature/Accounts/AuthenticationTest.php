<?php

namespace Tests\Feature\Accounts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get(route('feed'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Log in');
        $this->get(route('register'))->assertOk()->assertSee('Create an account');
    }

    public function test_a_user_can_log_in_with_any_email_casing(): void
    {
        $user = User::factory()->create(['email' => 'mia@example.com']);
        $this->get(route('login'));
        $guestSession = session()->getId();

        $this->post(route('login'), ['email' => 'Mia@Example.com', 'password' => 'password'])
            ->assertRedirect(route('feed'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($guestSession, session()->getId());
    }

    public function test_a_wrong_password_shows_an_error_and_keeps_the_email(): void
    {
        User::factory()->create(['email' => 'mia@example.com']);

        $this->from(route('login'))
            ->post(route('login'), ['email' => 'mia@example.com', 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'That email and password do not match.'])
            ->assertSessionHasInput('email', 'mia@example.com');

        $this->assertGuest();
    }

    public function test_repeated_failures_lock_the_login(): void
    {
        User::factory()->create(['email' => 'mia@example.com']);

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login'), ['email' => 'mia@example.com', 'password' => 'wrong']);
        }

        $this->post(route('login'), ['email' => 'mia@example.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertStringStartsWith('Too many tries.', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_a_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_a_visitor_can_register_with_a_lowercased_username(): void
    {
        $this->post(route('register'), $this->registration(['username' => 'Mia.Holm_7']))
            ->assertRedirect(route('feed'));

        $this->assertAuthenticatedAs(User::firstWhere('username', 'mia.holm_7'));
        $this->assertDatabaseHas('users', ['email' => 'mia@example.com']);
    }

    public function test_a_username_cannot_be_taken_twice(): void
    {
        User::factory()->create(['username' => 'mia']);

        $this->post(route('register'), $this->registration(['username' => 'MIA']))
            ->assertSessionHasErrors(['username' => 'That username is taken.']);

        $this->assertGuest();
    }

    #[DataProvider('invalidUsernames')]
    public function test_invalid_usernames_are_rejected(mixed $username): void
    {
        $this->post(route('register'), $this->registration(['username' => $username]))
            ->assertSessionHasErrors('username');
    }

    public static function invalidUsernames(): array
    {
        return [
            'empty' => [''],
            'space' => ['mia holm'],
            'dash' => ['mia-holm'],
            'accent' => ['mía'],
            'only dots' => ['..'],
            'too long' => [str_repeat('a', 31)],
            'list' => [['mia']],
        ];
    }

    private function registration(array $overrides = []): array
    {
        return [
            'name' => 'Mia Holm',
            'username' => 'mia',
            'email' => 'Mia@Example.com',
            'password' => 'a-long-password',
            ...$overrides,
        ];
    }
}

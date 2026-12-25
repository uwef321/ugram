<?php

namespace Tests\Feature\Accounts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->user = User::factory()->create(['name' => 'Mia Holm', 'username' => 'mia']);
        $this->actingAs($this->user);
    }

    public function test_your_own_profile_offers_editing_and_a_first_photo(): void
    {
        $this->get('/@mia')
            ->assertOk()
            ->assertSee('Mia Holm')
            ->assertSee('Edit profile')
            ->assertSee('You have not shared a photo yet')
            ->assertDontSee('data-follow=', false);
    }

    public function test_another_profile_shows_counts_and_a_follow_button(): void
    {
        $other = User::factory()->create(['username' => 'leo.k', 'bio' => 'Film only.']);
        $other->followers()->attach(User::factory(3)->create());

        $this->get('/@leo.k')
            ->assertOk()
            ->assertSee('Film only.')
            ->assertSeeInOrder(['3', 'followers', '0', 'following'])
            ->assertSee('data-follow=', false)
            ->assertDontSee('Edit profile');
    }

    public function test_a_profile_paginates_its_photos(): void
    {
        foreach (range(1, 13) as $number) {
            $this->user->posts()->create(['image_path' => "posts/{$number}.jpg"]);
        }

        $this->get('/@mia')->assertOk()->assertSee('posts/13.jpg')->assertDontSee('posts/1.jpg')->assertSee('Next');
        $this->get('/@mia?page=2')->assertOk()->assertSee('posts/1.jpg')->assertDontSee('posts/13.jpg');
    }

    public function test_liked_photos_are_marked_only_for_the_person_who_liked_them(): void
    {
        $post = $this->user->posts()->create(['image_path' => 'posts/1.jpg']);
        $other = User::factory()->create();
        $other->likes()->create(['post_id' => $post->id]);

        $this->get('/@mia')->assertOk()->assertDontSee('You like this');
        $this->actingAs($other)->get('/@mia')->assertOk()->assertSee('You like this');
    }

    public function test_a_profile_can_be_updated_without_a_new_avatar(): void
    {
        $this->user->update(['avatar_path' => 'avatars/current.jpg']);

        $this->put(route('profile.update'), $this->details(['username' => 'Mia.New', 'bio' => 'Harbours and fog.']))
            ->assertRedirect('/@mia.new');

        $this->user->refresh();
        $this->assertSame('Harbours and fog.', $this->user->bio);
        $this->assertSame('avatars/current.jpg', $this->user->avatar_path);
    }

    public function test_a_new_avatar_replaces_the_old_file(): void
    {
        $this->put(route('profile.update'), $this->details(['avatar' => UploadedFile::fake()->image('first.jpg')]));
        $firstPath = $this->user->refresh()->avatar_path;
        Storage::disk('public')->assertExists($firstPath);

        $this->put(route('profile.update'), $this->details(['avatar' => UploadedFile::fake()->image('second.png')]));

        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($this->user->refresh()->avatar_path);
    }

    public function test_an_avatar_must_be_a_small_enough_image(): void
    {
        $this->put(route('profile.update'), $this->details(['avatar' => UploadedFile::fake()->create('notes.pdf', 10)]))
            ->assertSessionHasErrors(['avatar' => 'Choose a JPG, PNG or WebP photo.']);

        $this->put(route('profile.update'), $this->details(['avatar' => UploadedFile::fake()->image('huge.jpg')->size(8193)]))
            ->assertSessionHasErrors(['avatar' => 'Choose a photo smaller than 8 MB.']);

        $this->assertNull($this->user->refresh()->avatar_path);
    }

    public function test_a_profile_cannot_take_another_username(): void
    {
        User::factory()->create(['username' => 'leo']);

        $this->put(route('profile.update'), $this->details(['username' => 'leo']))->assertSessionHasErrors('username');
        $this->put(route('profile.update'), $this->details())->assertSessionHasNoErrors();
    }

    public function test_the_edit_page_shows_current_details(): void
    {
        $this->get(route('profile.edit'))->assertOk()->assertSee('value="mia"', false);
    }

    private function details(array $overrides = []): array
    {
        return ['name' => 'Mia Holm', 'username' => 'mia', 'bio' => '', ...$overrides];
    }
}

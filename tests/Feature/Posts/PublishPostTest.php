<?php

namespace Tests\Feature\Posts;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublishPostTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->me = User::factory()->create();
        $this->actingAs($this->me);
    }

    public function test_form_can_be_opened(): void
    {
        $this->get(route('posts.create'))->assertOk()->assertSee('Choose a photo');
    }

    public function test_photo_is_stored_and_shown(): void
    {
        $response = $this->post(route('posts.store'), [
            'image' => UploadedFile::fake()->image('beach.jpg', 800, 600),
            'caption' => "Two\r\nlines",
            'location' => 'Porto, Portugal',
        ]);

        $post = $this->me->posts()->sole();
        $response->assertRedirect(route('posts.show', $post));
        Storage::disk('public')->assertExists($post->image_path);
        $this->assertStringStartsWith('posts/', $post->image_path);
        $this->assertSame("Two\nlines", $post->caption);

        $this->get(route('posts.show', $post))->assertOk()->assertSee('Porto, Portugal')->assertSee($post->imageUrl());
    }

    public function test_caption_and_location_are_optional(): void
    {
        $this->post(route('posts.store'), ['image' => UploadedFile::fake()->image('beach.png')]);

        $post = $this->me->posts()->sole();
        $this->assertNull($post->caption);
        $this->get(route('posts.show', $post))->assertOk();
    }

    #[DataProvider('invalidInput')]
    public function test_invalid_input_is_rejected(string $field, callable $input): void
    {
        $this->post(route('posts.store'), [
            'image' => UploadedFile::fake()->image('beach.jpg'),
            ...$input(),
        ])->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('posts');
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public static function invalidInput(): array
    {
        return [
            'no photo' => ['image', fn () => ['image' => null]],
            'wrong type' => ['image', fn () => ['image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')]],
            'gif' => ['image', fn () => ['image' => UploadedFile::fake()->image('beach.gif')]],
            'too large' => ['image', fn () => ['image' => UploadedFile::fake()->image('beach.jpg')->size(8193)]],
            'long caption' => ['caption', fn () => ['caption' => str_repeat('a', 2201)]],
            'long location' => ['location', fn () => ['location' => str_repeat('a', 81)]],
        ];
    }

    public function test_owner_deletes_the_post_and_its_file(): void
    {
        $post = $this->postWithFile($this->me);

        $this->get(route('posts.show', $post))->assertSee('Delete photo');
        $this->delete(route('posts.destroy', $post))->assertRedirect(route('users.show', $this->me));

        $this->assertModelMissing($post);
        Storage::disk('public')->assertMissing($post->image_path);
    }

    public function test_nobody_else_can_delete_the_post(): void
    {
        $post = $this->postWithFile(User::factory()->create());

        $this->get(route('posts.show', $post))->assertDontSee('Delete photo');
        $this->delete(route('posts.destroy', $post))->assertForbidden();

        $this->assertModelExists($post);
        Storage::disk('public')->assertExists($post->image_path);
    }

    private function postWithFile(User $author): Post
    {
        $post = Post::factory()->for($author)->create();
        Storage::disk('public')->put($post->image_path, 'photo');

        return $post;
    }
}

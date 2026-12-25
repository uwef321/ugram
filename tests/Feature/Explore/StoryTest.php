<?php

namespace Tests\Feature\Explore;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_a_story_is_stored_for_a_day(): void
    {
        $this->freezeSecond();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('stories.store'), ['image' => UploadedFile::fake()->image('beach.jpg', 90, 160)])
            ->assertRedirect()
            ->assertSessionHas('status');

        $story = $user->stories()->sole();

        $this->assertEquals(now()->addDay(), $story->expires_at);
        Storage::disk('public')->assertExists($story->image_path);
    }

    #[DataProvider('rejectedFiles')]
    public function test_unsuitable_files_are_rejected(?UploadedFile $file): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('stories.store'), ['image' => $file])
            ->assertSessionHasErrorsIn('story', 'image');

        $this->assertDatabaseEmpty('stories');
    }

    public static function rejectedFiles(): array
    {
        return [
            'nothing' => [null],
            'a gif' => [UploadedFile::fake()->image('loop.gif')],
            'a document' => [UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')],
            'a huge photo' => [UploadedFile::fake()->image('huge.jpg')->size(8193)],
        ];
    }

    public function test_the_owner_can_delete_a_story_and_its_file(): void
    {
        $user = User::factory()->create();
        $story = $this->story($user);

        $this->actingAs($user)->delete(route('stories.destroy', $story))->assertRedirect();

        $this->assertModelMissing($story);
        Storage::disk('public')->assertMissing($story->image_path);
    }

    public function test_nobody_else_can_delete_a_story(): void
    {
        $story = $this->story(User::factory()->create());

        $this->actingAs(User::factory()->create())->delete(route('stories.destroy', $story))->assertForbidden();

        $this->assertModelExists($story);
        Storage::disk('public')->assertExists($story->image_path);
    }

    public function test_guests_cannot_add_stories(): void
    {
        $this->post(route('stories.store'))->assertRedirect(route('login'));
    }

    public function test_the_tray_shows_live_stories_from_the_viewer_and_people_they_follow(): void
    {
        $viewer = User::factory()->create(['name' => 'Vera Viewer']);
        $followed = User::factory()->create(['name' => 'Fiona Followed']);
        $lapsed = User::factory()->create(['name' => 'Lars Lapsed']);
        $stranger = User::factory()->create(['name' => 'Stan Stranger']);
        $viewer->following()->attach([$followed->id, $lapsed->id]);

        $this->story($followed);
        $this->story($followed);
        $this->story($viewer);
        $this->story($stranger);
        $this->story($lapsed)->update(['expires_at' => now()->subMinute()]);

        $tray = $this->actingAs($viewer)->withViewErrors([])->blade('<x-story.tray />');

        $tray->assertSeeInOrder(['Your story', 'Fiona Followed']);
        $tray->assertDontSee('Lars Lapsed');
        $tray->assertDontSee('Stan Stranger');
    }

    public function test_each_person_appears_once_with_all_their_photos(): void
    {
        $viewer = User::factory()->create();
        $followed = User::factory()->create();
        $viewer->following()->attach($followed);
        $this->story($followed);
        $this->story($followed);

        $tray = (string) $this->actingAs($viewer)->withViewErrors([])->blade('<x-story.tray />');

        $this->assertSame(1, substr_count($tray, 'data-story-open'));
        $this->assertSame(2, substr_count($tray, 'data-story-slide'));
    }

    public function test_only_other_peoples_stories_can_be_marked_unseen(): void
    {
        $viewer = User::factory()->create();
        $followed = User::factory()->create();
        $viewer->following()->attach($followed);
        $this->story($viewer);
        $this->story($followed);

        $tray = (string) $this->actingAs($viewer)->withViewErrors([])->blade('<x-story.tray />');

        $this->assertSame(1, substr_count($tray, 'data-story-unseen'));
    }

    public function test_only_the_viewers_own_stories_offer_deletion(): void
    {
        $viewer = User::factory()->create();
        $followed = User::factory()->create();
        $viewer->following()->attach($followed);
        $own = $this->story($viewer);
        $other = $this->story($followed);

        $this->actingAs($viewer)->withViewErrors([])->blade('<x-story.tray />')
            ->assertSee(route('stories.destroy', $own))
            ->assertDontSee(route('stories.destroy', $other));
    }

    public function test_the_tray_query_count_does_not_grow_with_people(): void
    {
        $viewer = User::factory()->create();

        User::factory(6)->create()->each(function (User $person) use ($viewer) {
            $viewer->following()->attach($person);
            $this->story($person);
        });

        DB::enableQueryLog();
        $this->actingAs($viewer)->withViewErrors([])->blade('<x-story.tray />');

        $this->assertCount(2, DB::getQueryLog());
    }

    private function story(User $user): Story
    {
        return $user->stories()->create([
            'image_path' => UploadedFile::fake()->image('story.jpg')->store('stories', 'public'),
            'expires_at' => now()->addDay(),
        ]);
    }
}

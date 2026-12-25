<?php

namespace Tests\Feature\Accounts;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeopleSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create(['name' => 'Mia Holm', 'username' => 'mia']));
        User::factory()->create(['name' => 'Leo Kern', 'username' => 'filmgrain']);
        User::factory()->create(['name' => 'Ada Voss', 'username' => 'ada.voss']);
    }

    public function test_people_are_found_by_name_or_username(): void
    {
        $this->get('/people?q=kern')->assertOk()->assertSee('Leo Kern')->assertDontSee('Ada Voss');
        $this->get('/people?q=@FILM')->assertOk()->assertSee('Leo Kern')->assertDontSee('Ada Voss');
    }

    public function test_everyone_else_is_listed_without_a_search(): void
    {
        $this->get('/people')->assertOk()->assertSee('Leo Kern')->assertSee('Ada Voss')->assertDontSee('Mia Holm');
    }

    public function test_a_search_without_matches_is_explained(): void
    {
        $this->get('/people?q=zzz')->assertOk()->assertSee('No one found');
    }

    public function test_long_lists_are_paginated_and_keep_the_search(): void
    {
        User::factory(21)->create(['name' => 'Sam Frost']);

        $this->get('/people?q=frost')->assertOk()->assertSee('q=frost&amp;page=2', false);
    }
}

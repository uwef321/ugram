<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const PEOPLE = [
        ['name' => 'Nora Lind', 'username' => 'noralind', 'bio' => 'Early trains and cold swims.'],
        ['name' => 'Tomas Reyes', 'username' => 'tomasreyes', 'bio' => 'Lisbon. Mostly street corners.'],
        ['name' => 'Aiko Mori', 'username' => 'aiko.mori', 'bio' => 'Balcony gardener.'],
        ['name' => 'Ben Okoro', 'username' => 'benokoro', 'bio' => 'Film on weekends, spreadsheets on weekdays.'],
        ['name' => 'Clara Voss', 'username' => 'claravoss', 'bio' => 'I photograph lunch.'],
        ['name' => 'Sami Haddad', 'username' => 'samihaddad', 'bio' => 'Walks, dogs, dogs on walks.'],
        ['name' => 'Ines Moreau', 'username' => 'ines.moreau', 'bio' => null],
    ];

    public function run(): void
    {
        $demo = User::factory()->create([
            'name' => 'Demo',
            'username' => 'demo',
            'email' => 'demo@example.com',
            'bio' => 'Just here for the photos.',
        ]);
        $people = User::factory(count(self::PEOPLE))->sequence(...self::PEOPLE)->create();

        $demo->following()->attach($people->take(5));
        $people->each(fn (User $person) => $person->following()->attach($demo));

        $this->call([PostSeeder::class, StorySeeder::class, MessageSeeder::class, AlertSeeder::class]);
    }
}

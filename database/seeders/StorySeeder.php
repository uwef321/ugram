<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class StorySeeder extends Seeder
{
    private const PHOTOS_PER_PERSON = [2, 3, 1, 2, 1];

    public function run(StoryPainter $painter): void
    {
        $number = 0;

        foreach (User::query()->oldest('id')->take(count(self::PHOTOS_PER_PERSON))->get() as $index => $person) {
            foreach (range(1, self::PHOTOS_PER_PERSON[$index]) as $ignored) {
                $number++;
                $path = "stories/demo-{$number}.jpg";
                $postedAt = now()->subMinutes(500 - $number * 47);

                Storage::disk('public')->put($path, $painter->paint($number));

                $person->stories()->make([
                    'image_path' => $path,
                    'expires_at' => $postedAt->copy()->addDay(),
                ])->forceFill(['created_at' => $postedAt])->save();
            }
        }
    }
}

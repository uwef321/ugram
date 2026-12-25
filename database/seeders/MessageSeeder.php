<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::where('username', 'demo')->firstOrFail();
        $followed = $demo->following()->orderBy('users.id')->limit(3)->get();

        $followed
            ->zip([$this->sunriseWalk(), $this->filmScans(), $this->marketTrip()])
            ->flatMap(fn ($pair) => $this->messages($demo, $pair[0], $pair[1] ?? []))
            ->sortBy('created_at')
            ->each(fn (array $message) => Message::forceCreate($message));
    }

    private function messages(User $demo, User $partner, array $lines): array
    {
        return array_map(function (array $line) use ($demo, $partner) {
            [$minutesAgo, $fromDemo, $body, $isRead] = [...$line, true];
            $sentAt = Carbon::now()->subMinutes($minutesAgo);

            return [
                'sender_id' => $fromDemo ? $demo->id : $partner->id,
                'recipient_id' => $fromDemo ? $partner->id : $demo->id,
                'body' => $body,
                'read_at' => $isRead ? $sentAt->copy()->addMinute() : null,
                'created_at' => $sentAt,
                'updated_at' => $sentAt,
            ];
        }, $lines);
    }

    private function sunriseWalk(): array
    {
        return [
            [1530, false, 'Your harbour photo is so calm. What time did you get there?'],
            [1524, true, 'Thank you! Around half past six, just before the ferries start.'],
            [1523, true, 'It was freezing though. Bring gloves.'],
            [1516, false, 'Worth it. I keep sleeping through every good sunrise.'],
            [95, true, 'I am going again on Saturday if you want to come along.'],
            [22, false, 'Yes, count me in.', false],
            [21, false, 'Should I bring the wide lens or keep it simple?', false],
        ];
    }

    private function filmScans(): array
    {
        return [
            [3010, true, 'Did your film come back from the lab yet?'],
            [2985, false, 'This morning! Half the roll is blurry and I love it.'],
            [2984, false, 'The ones from the train turned out best.'],
            [2970, true, 'Please post the train ones.'],
            [310, false, 'Scanning them tonight.'],
            [304, true, 'Perfect, I will keep an eye on the feed.'],
        ];
    }

    private function marketTrip(): array
    {
        return [
            [5900, true, 'Where was that flower stall in your last post?'],
            [5840, false, 'The Sunday market behind the old station. Go early, the good ones are gone by ten.', false],
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'image_path' => 'posts/'.fake()->uuid().'.jpg',
            'caption' => fake()->sentence(),
            'location' => fake()->city(),
        ];
    }
}

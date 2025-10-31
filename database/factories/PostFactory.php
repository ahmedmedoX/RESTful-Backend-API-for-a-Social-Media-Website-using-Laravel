<?php

namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        $random=fake()->numberBetween(0,1);
        if ($random==1)
        {
            return [
                //
                'user_id' => User::inRandomOrder()->first(),
                'title' => fake()->realText(255),
                'body' => fake()->realText(255),
                'cover_image_url' => fake()->url(),
                'pinned' => fake()->numberBetween(0,1)
            ];
        }else
        {
        return [
            'user_id' => User::inRandomOrder()->first(),
            'title' => fake()->realText(255),
            'body' => fake()->realText(255),
            'cover_image_url' => fake()->url(),
            'pinned' => fake()->numberBetween(0,1)
        ];
        }
    }
}

<?php

namespace Database\Factories;
use App\Models\Post;
use App\Models\PostTag;
use App\Models\tags;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\post_tag>
 */
class PostTagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tag_id' => tags::inRandomOrder()->first(),
            'post_id'=> Post::inRandomOrder()->first()
        ];
    }
}

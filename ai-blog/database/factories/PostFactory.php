<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => fake()->sentence(), 'body' => fake()->paragraphs(5, true), 'category_id' => Category::factory(), 'user_id' => User::factory(), 'feature_image' => 'https://picsum.photos/seed/'.fake()->uuid().'/1200/800'];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
// use \App\Models\Model;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;

class BlogModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(rand(10, 20));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'author_id' => User::factory(),
            'category_id' => Category::factory(),
            'bodycontent' => fake()->paragraphs(4, true),
        ];
    }
}

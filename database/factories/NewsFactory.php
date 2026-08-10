<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NewsFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(6),
            'excerpt' => fake()->sentence(20),
            'content' => implode("\n\n", fake()->paragraphs(5)),
            'status' => 'published',
            'published_at' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }
}

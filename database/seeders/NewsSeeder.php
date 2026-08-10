<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $headlines = [
            'CricZone Premier League Kicks Off with a Bang',
            'Box Cricket Championship Set to Return This Season',
            'Star All-Rounder Signs with Mumbai Warriors',
            'Record-Breaking Chase Stuns Fans in Thriller Finish',
            'New Turf Technology Introduced at Box Cricket Arenas',
            'Youngster Claims Purple Cap After Blistering Spell',
        ];

        foreach ($headlines as $title) {
            News::create([
                'user_id' => $admin?->id,
                'title' => $title,
                'excerpt' => fake()->sentence(20),
                'content' => implode("\n\n", fake()->paragraphs(6)),
                'status' => 'published',
                'published_at' => fake()->dateTimeBetween('-2 months', 'now'),
            ]);
        }

        News::factory(6)->create(['user_id' => $admin?->id]);
    }
}

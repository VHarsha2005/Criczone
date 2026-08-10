<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\Tournament;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Tournament::all() as $tournament) {
            $gallery = Gallery::create([
                'album_name' => $tournament->name.' Highlights',
                'description' => 'Best moments from '.$tournament->name,
                'tournament_id' => $tournament->id,
            ]);

            for ($i = 1; $i <= 6; $i++) {
                GalleryPhoto::create([
                    'gallery_id' => $gallery->id,
                    'photo_path' => 'gallery/placeholder-'.rand(1, 6).'.jpg',
                    'caption' => 'Match action shot #'.$i,
                ]);
            }
        }
    }
}

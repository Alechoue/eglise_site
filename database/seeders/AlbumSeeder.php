<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AlbumSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'title' => "Fête de l'été",
                'slug' => 'fete-ete',
                'description' => 'Quelques souvenirs de notre fête communautaire.',
                'taken_at' => now()->subMonth(),
                'photos' => [
                    'Photo 1',
                    'Photo 2',
                    'Photo 3',
                ],
            ],
            [
                'title' => 'Journée solidaire',
                'slug' => 'journee-solidaire',
                'description' => 'Des images de notre journée de service dans le quartier.',
                'taken_at' => now()->subMonths(2),
                'photos' => [
                    'Photo 4',
                    'Photo 5',
                    'Photo 6',
                ],
            ],
        ] as $albumData) {
            $album = Album::updateOrCreate(
                ['slug' => $albumData['slug']],
                [
                    'title' => $albumData['title'],
                    'description' => $albumData['description'],
                    'taken_at' => $albumData['taken_at'],
                ],
            );

            foreach ($albumData['photos'] as $index => $caption) {
                $position = $index + 1;
                $path = "gallery/{$album->slug}/photo-{$position}.svg";

                if (! Storage::disk('uploads')->put($path, $this->placeholderSvg($album->title, $caption))) {
                    throw new RuntimeException("Impossible de créer l’image de démonstration [{$path}].");
                }

                Photo::updateOrCreate(
                    ['album_id' => $album->id, 'position' => $position],
                    ['path' => $path, 'caption' => $caption],
                );
            }
        }
    }

    private function placeholderSvg(string $albumTitle, string $caption): string
    {
        $title = htmlspecialchars($albumTitle, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $label = htmlspecialchars($caption, ENT_QUOTES | ENT_XML1, 'UTF-8');

        return <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800">
                <defs>
                    <linearGradient id="background" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#4c1d95"/>
                        <stop offset="1" stop-color="#8b5cf6"/>
                    </linearGradient>
                </defs>
                <rect width="1200" height="800" fill="url(#background)"/>
                <circle cx="980" cy="170" r="115" fill="#d4a72c" opacity=".9"/>
                <path d="M0 620 280 390l210 170 240-250 470 390v100H0Z" fill="#ede9fe" opacity=".8"/>
                <text x="600" y="350" fill="#fff" font-family="system-ui,sans-serif" font-size="76" font-weight="700" text-anchor="middle">{$label}</text>
                <text x="600" y="440" fill="#fff" font-family="system-ui,sans-serif" font-size="34" text-anchor="middle">{$title}</text>
            </svg>
            SVG;
    }
}

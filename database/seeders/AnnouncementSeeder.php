<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'title' => 'Changement d’horaire',
                'body' => 'La prochaine rencontre commencera à l’horaire indiqué sur la page Horaires et lieu.',
                'days_ago' => 1,
            ],
            [
                'title' => 'Collecte de vêtements',
                'body' => 'Une collecte de vêtements est organisée pour soutenir les personnes du quartier.',
                'days_ago' => 2,
            ],
            [
                'title' => 'Inscriptions à la chorale',
                'body' => 'Les personnes intéressées peuvent contacter la communauté pour en savoir plus.',
                'days_ago' => 3,
            ],
        ] as $announcement) {
            Announcement::updateOrCreate(
                ['title' => $announcement['title']],
                [
                    'body' => $announcement['body'],
                    'published_at' => now()->subDays($announcement['days_ago']),
                    'is_published' => true,
                ],
            );
        }
    }
}

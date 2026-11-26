<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            [
                'title' => 'Soirée de louange',
                'description' => 'Un temps de chants et de partage ouvert à tous.',
                'days' => 5,
                'time' => '18:30',
                'location' => 'Salle communautaire',
            ],
            [
                'title' => 'Journée de nettoyage du quartier',
                'description' => 'Une journée pour prendre soin ensemble de notre quartier.',
                'days' => 12,
                'time' => '09:00',
                'location' => 'Point de rencontre habituel',
            ],
            [
                'title' => 'Repas communautaire',
                'description' => 'Un repas partagé dans une ambiance conviviale.',
                'days' => 19,
                'time' => '12:00',
                'location' => 'Salle communautaire',
            ],
            [
                'title' => 'Conférence pour les familles',
                'description' => 'Un moment d’échange autour de la vie de famille.',
                'days' => 26,
                'time' => '15:00',
                'location' => 'Salle communautaire',
            ],
        ] as $event) {
            Event::updateOrCreate(
                ['title' => $event['title']],
                [
                    'description' => $event['description'],
                    'starts_at' => now()->addDays($event['days'])->setTimeFromTimeString($event['time']),
                    'location' => $event['location'],
                    'is_published' => true,
                ],
            );
        }
    }
}

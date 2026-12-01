<?php

namespace Database\Seeders;

use App\Models\Sermon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SermonSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Sermon::updateOrCreate(
            ['video_id' => Sermon::PLACEHOLDER_VIDEO_ID],
            [
                'title' => 'Prédication de démonstration',
                'preached_at' => now()->subDays(7)->toDateString(),
                'is_published' => true,
            ],
        );
    }
}

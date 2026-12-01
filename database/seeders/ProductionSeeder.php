<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $settings = [
            'name' => 'Église',
            'short_name' => 'Église',
            'tagline' => '',
            'address' => '',
            'city' => '',
            'phone' => '',
            'email' => '',
            'schedules' => [],
            'socials' => ['facebook' => null, 'youtube' => null],
            'donation_url' => '',
            'map_url' => null,
            'logo_path' => null,
            'favicon_path' => null,
            'content' => [
                'home' => [
                    'hero_title' => 'Bienvenue chez nous',
                    'introduction' => [
                        'title' => '',
                        'description' => '',
                    ],
                    'highlights' => [],
                    'actions' => [
                        'visit' => 'Découvrir nos horaires',
                        'donate' => 'Soutenir notre communauté',
                    ],
                    'schedules' => [
                        'title' => 'Nos rendez-vous réguliers',
                        'description' => '',
                    ],
                    'events' => [
                        'title' => 'Événements à venir',
                        'description' => '',
                        'link_text' => 'Tous les événements',
                    ],
                    'announcements' => [
                        'title' => 'Dernières annonces',
                        'description' => '',
                        'link_text' => 'Toutes les annonces',
                    ],
                ],
                'about' => [
                    'title' => 'À propos',
                    'description' => '',
                    'paragraphs' => [],
                    'vision' => [
                        'title' => 'Notre vision',
                        'values' => [],
                    ],
                ],
            ],
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['setting_key' => $key],
                ['value' => $value],
            );
        }

        Cache::forget(Setting::CACHE_KEY);
    }
}

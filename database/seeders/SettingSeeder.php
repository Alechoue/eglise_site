<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('church') as $key => $value) {
            Setting::updateOrCreate(
                ['setting_key' => $key],
                ['value' => $value],
            );
        }

        Cache::forget(Setting::CACHE_KEY);
    }
}

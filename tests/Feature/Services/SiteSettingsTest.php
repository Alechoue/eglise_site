<?php

use App\Models\Setting;
use App\Services\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('uses church defaults when the settings table is empty', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(config('church.name'))
        ->assertSee(config('church.content.home.hero_title'));
});

test('uses configuration defaults for values missing from stored settings', function () {
    Setting::create([
        'setting_key' => 'socials',
        'value' => ['facebook' => 'https://social.example/facebook'],
    ]);

    $settings = app(SiteSettings::class)->all();

    expect($settings['socials']['facebook'])->toBe('https://social.example/facebook')
        ->and($settings['socials']['youtube'])->toBe(config('church.socials.youtube'));
});

test('updates the public site after a setting is saved and its cache is cleared', function () {
    $setting = Setting::create([
        'setting_key' => 'short_name',
        'value' => 'Nom avant modification',
    ]);

    expect(app(SiteSettings::class)->get('short_name'))->toBe('Nom avant modification');

    $setting->value = 'Nom après modification';
    $setting->save();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Nom après modification')
        ->assertDontSee('Nom avant modification');
});

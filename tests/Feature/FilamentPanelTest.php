<?php

test('the admin login page is available in French', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSeeText('Connexion')
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertSeeText(config('church.name'));
});

test('guests are redirected away from the admin dashboard', function () {
    $this->get('/admin')
        ->assertRedirect('/admin/login');
});

test('the content management routes are registered', function () {
    foreach ([
        '/admin/events',
        '/admin/announcements',
        '/admin/sermons',
        '/admin/albums',
        '/admin/manage-settings',
    ] as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }
});

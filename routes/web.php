<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Models\Album;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::view('/a-propos', 'pages.about')->name('about');
Route::view('/horaires-et-lieu', 'pages.visit')->name('visit');
Route::get('/predications', [PageController::class, 'sermons'])->name('sermons');
Route::view('/don', 'pages.donate')->name('donate');
Route::get('/evenements', [EventController::class, 'index'])->name('events.index');
Route::get('/evenements/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/annonces', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/galerie', [AlbumController::class, 'index'])->name('gallery.index');
Route::get('/galerie/{album:slug}', [AlbumController::class, 'show'])->name('gallery.show');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

Route::get('/sitemap.xml', function () {
    $urls = collect([
        ['loc' => url('/')],
        ['loc' => route('about')],
        ['loc' => route('visit')],
        ['loc' => route('sermons')],
        ['loc' => route('donate')],
        ['loc' => route('events.index')],
        ['loc' => route('announcements.index')],
        ['loc' => route('gallery.index')],
        ['loc' => route('contact.show')],
    ]);

    $events = Event::published()
        ->upcoming()
        ->get(['id', 'title', 'updated_at'])
        ->map(fn (Event $event) => [
            'loc' => route('events.show', $event),
            'lastmod' => $event->updated_at?->toAtomString(),
        ]);

    $albums = Album::query()
        ->get(['slug', 'updated_at'])
        ->map(fn (Album $album) => [
            'loc' => route('gallery.show', $album),
            'lastmod' => $album->updated_at?->toAtomString(),
        ]);

    $urls = $urls
        ->concat($events)
        ->concat($albums)
        ->values();

    return response()
        ->view('sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

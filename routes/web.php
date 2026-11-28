<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::view('/a-propos', 'pages.about')->name('about');
Route::view('/horaires-et-lieu', 'pages.visit')->name('visit');
Route::view('/predications', 'pages.sermons')->name('sermons');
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

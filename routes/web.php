<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/a-propos', 'pages.about')->name('about');
Route::view('/horaires-et-lieu', 'pages.visit')->name('visit');
Route::view('/predications', 'pages.sermons')->name('sermons');
Route::view('/don', 'pages.donate')->name('donate');

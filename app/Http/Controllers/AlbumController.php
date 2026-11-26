<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Contracts\View\View;

class AlbumController extends Controller
{
    public function index(): View
    {
        $albums = Album::query()
            ->with(['coverPhoto'])
            ->withCount('photos')
            ->orderByDesc('taken_at')
            ->orderBy('title')
            ->paginate(9);

        return view('gallery.index', compact('albums'));
    }

    public function show(Album $album): View
    {
        $album->load('photos');

        return view('gallery.show', compact('album'));
    }
}

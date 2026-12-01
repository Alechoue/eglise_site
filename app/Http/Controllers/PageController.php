<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Sermon;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $events = Event::published()
            ->upcoming()
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        $announcements = Announcement::published()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('pages.home', compact('events', 'announcements'));
    }

    public function sermons(): View
    {
        $sermons = Sermon::published()
            ->orderByDesc('preached_at')
            ->orderByDesc('id')
            ->get();

        return view('pages.sermons', compact('sermons'));
    }
}

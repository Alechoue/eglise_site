<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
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
}

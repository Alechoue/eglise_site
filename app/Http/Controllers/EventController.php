<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::published()
            ->upcoming()
            ->orderBy('starts_at')
            ->paginate(9);

        return view('events.index', compact('events'));
    }

    public function show(Event $event): View
    {
        abort_unless(
            $event->is_published && $event->starts_at->greaterThanOrEqualTo(now()),
            404,
        );

        return view('events.show', compact('event'));
    }
}

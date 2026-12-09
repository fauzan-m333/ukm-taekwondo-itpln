<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->orderByDesc('date_start')
            ->paginate(12);

        return view(
            'kegiatan',
            compact('events')
        );
    }

    public function show(Event $event): View
    {
        return view(
            'kegiatan-detail',
            compact('event')
        );
    }
}
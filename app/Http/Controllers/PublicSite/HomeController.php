<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Schedule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::query()
            ->active()
            ->ordered()
            ->limit(3)
            ->get();

        $events = Event::query()
            ->orderByDesc('date_start')
            ->limit(3)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $athletes = Athlete::query()
            ->active()
            ->orderBy('name')
            ->limit(4)
            ->get();

        $achievements = Achievement::query()
            ->with('athlete')
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $albums = GalleryAlbum::query()
            ->with([
                'media' => function ($query) {
                    $query->ordered();
                },
            ])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('home', compact(
            'schedules',
            'events',
            'announcements',
            'athletes',
            'achievements',
            'albums',
        ));
    }
}
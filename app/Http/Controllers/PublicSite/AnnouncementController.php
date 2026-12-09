<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->paginate(12);

        return view(
            'berita',
            compact('announcements')
        );
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view(
            'berita-detail',
            compact('announcement')
        );
    }
}
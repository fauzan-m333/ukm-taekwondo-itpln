<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\MembershipRegistration;
use App\Models\Schedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'athleteCount' => Athlete::count(),
            'eventCount' => Event::count(),
            'activeScheduleCount' => Schedule::active()->count(),
            'publishedAnnouncementCount' => Announcement::published()->count(),
            'pendingRegistrationCount' => MembershipRegistration::pending()->count(),
            'unreadMessageCount' => ContactMessage::unread()->count(),

            'latestEvents' => Event::query()
                ->orderByDesc('date_start')
                ->limit(5)
                ->get(),
        ]);
    }
}
<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::query()
            ->active()
            ->ordered()
            ->get();

        return view('jadwal', compact('schedules'));
    }
}
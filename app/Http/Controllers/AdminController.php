<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\Activity;
use App\Models\Schedule;

class AdminController extends Controller
{
    public function index()
    {
        $athleteCount = Athlete::count();
        $activityCount = Activity::count();
        $scheduleCount = Schedule::count();

        return view('admin.dashboard', compact(
            'athleteCount',
            'activityCount',
            'scheduleCount'
        ));
    }
}
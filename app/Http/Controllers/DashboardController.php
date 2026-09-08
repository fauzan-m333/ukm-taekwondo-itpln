<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\Activity;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        $athleteCount = Athlete::count();

        $activityCount = Activity::count();

        $scheduleCount = Schedule::count();

        $latestActivities = Activity::orderBy(
            'activity_date',
            'desc'
        )->take(3)->get();

        $upcomingSchedules = Schedule::orderBy(
            'id',
            'asc'
        )->take(5)->get();

        return view('admin.dashboard', compact(
            'athleteCount',
            'activityCount',
            'scheduleCount',
            'latestActivities',
            'upcomingSchedules'
        ));
    }
}
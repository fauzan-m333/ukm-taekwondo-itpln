<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        $achievements = Achievement::query()
            ->with('athlete')
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view(
            'prestasi',
            compact('achievements')
        );
    }
}
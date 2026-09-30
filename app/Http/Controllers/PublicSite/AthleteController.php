<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use Illuminate\View\View;

class AthleteController extends Controller
{
    public function index(): View
    {
        $athletes = Athlete::query()
            ->active()
            ->orderBy('name')
            ->paginate(12);

        return view(
            'atlet',
            compact('athletes')
        );
    }

    public function show(string $slug): View
    {
        $athlete = Athlete::query()
            ->where('slug', $slug)
            ->whereIn('status', [
                'active',
                'alumni',
            ])
            ->with([
                'achievements' => function ($query) {
                    $query
                        ->orderByDesc('year')
                        ->orderByDesc('created_at');
                },
            ])
            ->firstOrFail();

        return view(
            'atlet-detail',
            compact('athlete')
        );
    }
}
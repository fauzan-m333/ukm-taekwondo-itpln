<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\OrganizationPeriod;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(): View
    {
        $activePeriod = OrganizationPeriod::query()
            ->active()
            ->with([
                'members' => function ($query) {
                    $query->ordered();
                },
            ])
            ->first();

        return view(
            'tentang',
            compact('activePeriod')
        );
    }
}
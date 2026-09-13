<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AchievementRequest;
use App\Models\Achievement;
use App\Models\Athlete;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        $achievements = Achievement::query()
            ->with('athlete')
            ->orderByDesc('year')
            ->orderBy('title')
            ->paginate(20);

        return view(
            'admin.achievements.index',
            compact('achievements')
        );
    }

    public function create(): View
    {
        return view(
            'admin.achievements.create',
            [
                'athletes' => $this->athletes(),
                'levels' => $this->levels(),
            ]
        );
    }

    public function store(
        AchievementRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['image'],
            $data['remove_image']
        );

        if ($data['type'] === Achievement::TYPE_TEAM) {
            $data['athlete_id'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request
                ->file('image')
                ->store(
                    'achievements/images',
                    'public'
                );
        }

        $achievement = Achievement::create($data);

        return redirect()
            ->route(
                'admin.achievements.edit',
                $achievement
            )
            ->with(
                'success',
                'Prestasi berhasil ditambahkan.'
            );
    }

    public function edit(
        Achievement $achievement
    ): View {
        return view(
            'admin.achievements.edit',
            [
                'achievement' => $achievement,
                'athletes' => $this->athletes(),
                'levels' => $this->levels(),
            ]
        );
    }

    public function update(
        AchievementRequest $request,
        Achievement $achievement
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['image'],
            $data['remove_image']
        );

        if ($data['type'] === Achievement::TYPE_TEAM) {
            $data['athlete_id'] = null;
        }

        if ($request->hasFile('image')) {
            if ($achievement->image) {
                Storage::disk('public')->delete(
                    $achievement->image
                );
            }

            $data['image'] = $request
                ->file('image')
                ->store(
                    'achievements/images',
                    'public'
                );
        } elseif (
            $request->boolean('remove_image')
            && $achievement->image
        ) {
            Storage::disk('public')->delete(
                $achievement->image
            );

            $data['image'] = null;
        }

        $achievement->update($data);

        return redirect()
            ->route(
                'admin.achievements.edit',
                $achievement
            )
            ->with(
                'success',
                'Prestasi berhasil diperbarui.'
            );
    }

    public function destroy(
        Achievement $achievement
    ): RedirectResponse {
        $achievement->delete();

        return redirect()
            ->route('admin.achievements.index')
            ->with(
                'success',
                'Prestasi berhasil dihapus.'
            );
    }

    private function athletes()
    {
        return Athlete::query()
            ->orderBy('name')
            ->get();
    }

    private function levels(): array
    {
        return [
            Achievement::LEVEL_INTERNAL => 'Internal',
            Achievement::LEVEL_KAMPUS => 'Kampus',
            Achievement::LEVEL_DAERAH => 'Daerah',
            Achievement::LEVEL_NASIONAL => 'Nasional',
            Achievement::LEVEL_INTERNASIONAL => 'Internasional',
        ];
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AthleteRequest;
use App\Models\Athlete;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AthleteController extends Controller
{
    public function index(): View
    {
        $athletes = Athlete::query()
            ->orderBy('name')
            ->paginate(20);

        return view(
            'admin.athletes.index',
            compact('athletes')
        );
    }

    public function create(): View
    {
        return view('admin.athletes.create');
    }

    public function store(
        AthleteRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['photo'],
            $data['remove_photo']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['name']
        );

        if ($request->hasFile('photo')) {
            $data['photo'] = $request
                ->file('photo')
                ->store(
                    'athletes/photos',
                    'public'
                );
        }

        $athlete = Athlete::create($data);

        return redirect()
            ->route(
                'admin.athletes.edit',
                $athlete
            )
            ->with(
                'success',
                'Data atlet berhasil ditambahkan.'
            );
    }

    public function edit(
        Athlete $athlete
    ): View {
        return view(
            'admin.athletes.edit',
            compact('athlete')
        );
    }

    public function update(
        AthleteRequest $request,
        Athlete $athlete
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['photo'],
            $data['remove_photo']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['name'],
            $athlete->id
        );

        if ($request->hasFile('photo')) {
            if ($athlete->photo) {
                Storage::disk('public')->delete(
                    $athlete->photo
                );
            }

            $data['photo'] = $request
                ->file('photo')
                ->store(
                    'athletes/photos',
                    'public'
                );
        } elseif (
            $request->boolean('remove_photo')
            && $athlete->photo
        ) {
            Storage::disk('public')->delete(
                $athlete->photo
            );

            $data['photo'] = null;
        }

        $athlete->update($data);

        return redirect()
            ->route(
                'admin.athletes.edit',
                $athlete
            )
            ->with(
                'success',
                'Data atlet berhasil diperbarui.'
            );
    }

    public function destroy(
        Athlete $athlete
    ): RedirectResponse {
        $athlete->delete();

        return redirect()
            ->route('admin.athletes.index')
            ->with(
                'success',
                'Data atlet berhasil dihapus.'
            );
    }

    private function makeUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'atlet';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Athlete::withTrashed()
                ->where('slug', $slug)
                ->when(
                    $ignoreId !== null,
                    fn ($query) => $query->whereKeyNot($ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
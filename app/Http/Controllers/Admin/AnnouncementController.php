<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->orderByDesc('created_at')
            ->paginate(20);

        return view(
            'admin.announcements.index',
            compact('announcements')
        );
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(
        AnnouncementRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['cover_image'],
            $data['remove_cover']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['title']
        );

        $data['created_by'] = $request->user()->id;

        if (! $request->boolean('is_published')) {
            $data['published_at'] = null;
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request
                ->file('cover_image')
                ->store(
                    'announcements/covers',
                    'public'
                );
        }

        $announcement = Announcement::create($data);

        return redirect()
            ->route(
                'admin.announcements.edit',
                $announcement
            )
            ->with(
                'success',
                'Berita berhasil dibuat.'
            );
    }

    public function edit(
        Announcement $announcement
    ): View {
        return view(
            'admin.announcements.edit',
            compact('announcement')
        );
    }

    public function update(
        AnnouncementRequest $request,
        Announcement $announcement
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['cover_image'],
            $data['remove_cover']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['title'],
            $announcement->id
        );

        if (! $request->boolean('is_published')) {
            $data['published_at'] = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($announcement->cover_image) {
                Storage::disk('public')->delete(
                    $announcement->cover_image
                );
            }

            $data['cover_image'] = $request
                ->file('cover_image')
                ->store(
                    'announcements/covers',
                    'public'
                );
        } elseif (
            $request->boolean('remove_cover')
            && $announcement->cover_image
        ) {
            Storage::disk('public')->delete(
                $announcement->cover_image
            );

            $data['cover_image'] = null;
        }

        $announcement->update($data);

        return redirect()
            ->route(
                'admin.announcements.edit',
                $announcement
            )
            ->with(
                'success',
                'Berita berhasil diperbarui.'
            );
    }

    public function destroy(
        Announcement $announcement
    ): RedirectResponse {
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with(
                'success',
                'Berita berhasil dihapus.'
            );
    }

    private function makeUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'berita';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Announcement::withTrashed()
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
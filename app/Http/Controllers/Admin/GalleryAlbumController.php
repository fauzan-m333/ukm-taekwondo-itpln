<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryAlbumRequest;
use App\Models\Event;
use App\Models\GalleryAlbum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryAlbumController extends Controller
{
    public function index(): View
    {
        $albums = GalleryAlbum::query()
            ->with('event')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view(
            'admin.gallery-albums.index',
            compact('albums')
        );
    }

    public function create(): View
    {
        $events = Event::query()
            ->orderByDesc('date_start')
            ->get();

        return view(
            'admin.gallery-albums.create',
            compact('events')
        );
    }

    public function store(
        GalleryAlbumRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['cover_image'],
            $data['remove_cover']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['title']
        );

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request
                ->file('cover_image')
                ->store(
                    'gallery/albums',
                    'public'
                );
        }

        $album = GalleryAlbum::create($data);

        return redirect()
            ->route(
                'admin.gallery-albums.edit',
                $album
            )
            ->with(
                'success',
                'Album galeri berhasil dibuat.'
            );
    }

    public function edit(
        GalleryAlbum $galleryAlbum
    ): View {
        $galleryAlbum->load([
            'event',
            'media',
        ]);

        $events = Event::query()
            ->orderByDesc('date_start')
            ->get();

        return view(
            'admin.gallery-albums.edit',
            compact(
                'galleryAlbum',
                'events'
            )
        );
    }

    public function update(
        GalleryAlbumRequest $request,
        GalleryAlbum $galleryAlbum
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['cover_image'],
            $data['remove_cover']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['title'],
            $galleryAlbum->id
        );

        if ($request->hasFile('cover_image')) {
            if ($galleryAlbum->cover_image) {
                Storage::disk('public')->delete(
                    $galleryAlbum->cover_image
                );
            }

            $data['cover_image'] = $request
                ->file('cover_image')
                ->store(
                    'gallery/albums',
                    'public'
                );
        } elseif (
            $request->boolean('remove_cover')
            && $galleryAlbum->cover_image
        ) {
            Storage::disk('public')->delete(
                $galleryAlbum->cover_image
            );

            $data['cover_image'] = null;
        }

        $galleryAlbum->update($data);

        return redirect()
            ->route(
                'admin.gallery-albums.edit',
                $galleryAlbum
            )
            ->with(
                'success',
                'Album galeri berhasil diperbarui.'
            );
    }

    public function destroy(
        GalleryAlbum $galleryAlbum
    ): RedirectResponse {
        /*
         * Soft delete.
         *
         * Cover dan gallery_media sengaja tidak dihapus karena
         * record album masih tersedia di database.
         */
        $galleryAlbum->delete();

        return redirect()
            ->route('admin.gallery-albums.index')
            ->with(
                'success',
                'Album galeri berhasil dihapus.'
            );
    }

    private function makeUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'galeri';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            GalleryAlbum::withTrashed()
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
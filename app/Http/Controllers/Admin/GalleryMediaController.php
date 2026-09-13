<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryMediaRequest;
use App\Models\GalleryAlbum;
use App\Models\GalleryMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryMediaController extends Controller
{
    public function store(
        GalleryMediaRequest $request,
        GalleryAlbum $galleryAlbum
    ): RedirectResponse {
        $data = $request->validated();

        $path = $request
            ->file('image')
            ->store(
                'gallery/media',
                'public'
            );

        GalleryMedia::create([
            'album_id' => $galleryAlbum->id,
            'type' => GalleryMedia::TYPE_IMAGE,
            'file_path' => $path,
            'caption' => $data['caption'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route(
                'admin.gallery-albums.edit',
                $galleryAlbum
            )
            ->with(
                'success',
                'Media galeri berhasil ditambahkan.'
            );
    }

    public function update(
        Request $request,
        GalleryAlbum $galleryAlbum,
        GalleryMedia $galleryMedia
    ): RedirectResponse {
        $this->ensureBelongsToAlbum(
            $galleryAlbum,
            $galleryMedia
        );

        $data = $request->validate([
            'caption' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $galleryMedia->update([
            'caption' => $data['caption'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route(
                'admin.gallery-albums.edit',
                $galleryAlbum
            )
            ->with(
                'success',
                'Media galeri berhasil diperbarui.'
            );
    }

    public function destroy(
        GalleryAlbum $galleryAlbum,
        GalleryMedia $galleryMedia
    ): RedirectResponse {
        $this->ensureBelongsToAlbum(
            $galleryAlbum,
            $galleryMedia
        );

        Storage::disk('public')->delete(
            $galleryMedia->file_path
        );

        $galleryMedia->delete();

        return redirect()
            ->route(
                'admin.gallery-albums.edit',
                $galleryAlbum
            )
            ->with(
                'success',
                'Media galeri berhasil dihapus.'
            );
    }

    private function ensureBelongsToAlbum(
        GalleryAlbum $galleryAlbum,
        GalleryMedia $galleryMedia
    ): void {
        abort_unless(
            $galleryMedia->album_id === $galleryAlbum->id,
            404
        );
    }
}
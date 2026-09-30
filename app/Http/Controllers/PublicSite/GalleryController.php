<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = GalleryAlbum::query()
            ->with([
                'media' => function ($query) {
                    $query->ordered();
                },
            ])
            ->orderByDesc('created_at')
            ->paginate(12);

        return view(
            'galeri',
            compact('albums')
        );
    }

    public function show(GalleryAlbum $galleryAlbum): View
    {
        $galleryAlbum->load([
            'media' => function ($query) {
                $query->ordered();
            },
            'event',
        ]);

        return view(
            'galeri-detail',
            compact('galleryAlbum')
        );
    }
}
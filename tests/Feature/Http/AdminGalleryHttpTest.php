<?php

namespace Tests\Feature\Http;

use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminGalleryHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function event(
        User $creator,
        array $overrides = []
    ): Event {
        return Event::create(
            array_merge([
                'title' => 'Kejuaraan Taekwondo',
                'slug' => 'kejuaraan-taekwondo',
                'description' => 'Kegiatan UKM Taekwondo.',
                'location' => 'GOR ITPLN',
                'date_start' => '2026-10-01 08:00:00',
                'date_end' => '2026-10-01 18:00:00',
                'cancelled_at' => null,
                'created_by' => $creator->id,
            ], $overrides)
        );
    }

    private function album(
        array $overrides = []
    ): GalleryAlbum {
        return GalleryAlbum::create(
            array_merge([
                'title' => 'Dokumentasi Latihan',
                'slug' => 'dokumentasi-latihan',
                'event_id' => null,
                'description' => 'Dokumentasi kegiatan latihan.',
                'cover_image' => null,
            ], $overrides)
        );
    }

    private function media(
        GalleryAlbum $album,
        array $overrides = []
    ): GalleryMedia {
        return GalleryMedia::create(
            array_merge([
                'album_id' => $album->id,
                'type' => GalleryMedia::TYPE_IMAGE,
                'file_path' => 'gallery/media/test.jpg',
                'caption' => 'Dokumentasi latihan.',
                'sort_order' => 1,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_gallery_admin_page(): void
    {
        $response = $this->get(
            route('admin.gallery-albums.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_gallery_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.gallery-albums.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_gallery_album_list(): void
    {
        $admin = $this->admin();
        $album = $this->album();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.gallery-albums.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.gallery-albums.index'
        );

        $response->assertSee(
            $album->title
        );
    }

    public function test_admin_can_create_gallery_album_connected_to_event(): void
    {
        $admin = $this->admin();
        $event = $this->event($admin);

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.gallery-albums.store'),
                [
                    'title' => 'Dokumentasi Kejuaraan',
                    'event_id' => $event->id,
                    'description' => 'Album kegiatan kejuaraan.',
                ]
            );

        $album = GalleryAlbum::query()
            ->where('title', 'Dokumentasi Kejuaraan')
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.gallery-albums.edit',
                $album
            )
        );

        $response->assertSessionHas('success');

        $this->assertSame(
            'dokumentasi-kejuaraan',
            $album->slug
        );

        $this->assertSame(
            $event->id,
            $album->event_id
        );
    }

    public function test_invalid_event_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.gallery-albums.create')
            )
            ->post(
                route('admin.gallery-albums.store'),
                [
                    'title' => 'Album Invalid',
                    'event_id' => 999999,
                ]
            );

        $response->assertRedirect(
            route('admin.gallery-albums.create')
        );

        $response->assertSessionHasErrors(
            'event_id'
        );

        $this->assertDatabaseMissing(
            'gallery_albums',
            [
                'title' => 'Album Invalid',
            ]
        );
    }

    public function test_soft_deleted_event_cannot_be_selected_for_new_album(): void
    {
        $admin = $this->admin();

        $event = $this->event($admin);

        $event->delete();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.gallery-albums.create')
            )
            ->post(
                route('admin.gallery-albums.store'),
                [
                    'title' => 'Album Event Terhapus',
                    'event_id' => $event->id,
                ]
            );

        $response->assertSessionHasErrors(
            'event_id'
        );

        $this->assertDatabaseMissing(
            'gallery_albums',
            [
                'title' => 'Album Event Terhapus',
            ]
        );
    }

    public function test_duplicate_album_title_generates_unique_slug(): void
    {
        $admin = $this->admin();

        $this->album([
            'title' => 'Latihan Bersama',
            'slug' => 'latihan-bersama',
        ]);

        $this
            ->actingAs($admin)
            ->post(
                route('admin.gallery-albums.store'),
                [
                    'title' => 'Latihan Bersama',
                ]
            )
            ->assertSessionHasNoErrors();

        $secondAlbum = GalleryAlbum::query()
            ->where('slug', 'latihan-bersama-2')
            ->firstOrFail();

        $this->assertSame(
            'Latihan Bersama',
            $secondAlbum->title
        );
    }

    public function test_album_slug_cannot_be_injected(): void
    {
        $admin = $this->admin();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.gallery-albums.store'),
                [
                    'title' => 'Album Aman',
                    'slug' => 'slug-palsu',
                ]
            )
            ->assertSessionHasNoErrors();

        $album = GalleryAlbum::query()
            ->where('title', 'Album Aman')
            ->firstOrFail();

        $this->assertSame(
            'album-aman',
            $album->slug
        );
    }

    public function test_admin_can_upload_album_cover(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $cover = UploadedFile::fake()
            ->image(
                'cover.jpg',
                1200,
                800
            );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.gallery-albums.store'),
                [
                    'title' => 'Album Dengan Cover',
                    'cover_image' => $cover,
                ]
            )
            ->assertSessionHasNoErrors();

        $album = GalleryAlbum::query()
            ->where('title', 'Album Dengan Cover')
            ->firstOrFail();

        $this->assertNotNull(
            $album->cover_image
        );

        Storage::disk('public')->assertExists(
            $album->cover_image
        );
    }

    public function test_admin_can_replace_album_cover(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $oldCover = 'gallery/albums/old-cover.jpg';

        Storage::disk('public')->put(
            $oldCover,
            'old-cover-content'
        );

        $album = $this->album([
            'cover_image' => $oldCover,
        ]);

        $newCover = UploadedFile::fake()
            ->image(
                'new-cover.jpg',
                1200,
                800
            );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.gallery-albums.update',
                    $album
                ),
                [
                    'title' => $album->title,
                    'event_id' => $album->event_id,
                    'description' => $album->description,
                    'cover_image' => $newCover,
                ]
            );

        $response->assertSessionHasNoErrors();

        $album->refresh();

        Storage::disk('public')->assertMissing(
            $oldCover
        );

        Storage::disk('public')->assertExists(
            $album->cover_image
        );

        $this->assertNotSame(
            $oldCover,
            $album->cover_image
        );
    }

    public function test_admin_can_remove_album_cover(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $coverPath = 'gallery/albums/remove-cover.jpg';

        Storage::disk('public')->put(
            $coverPath,
            'cover-content'
        );

        $album = $this->album([
            'cover_image' => $coverPath,
        ]);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.gallery-albums.update',
                    $album
                ),
                [
                    'title' => $album->title,
                    'description' => $album->description,
                    'remove_cover' => 1,
                ]
            );

        $response->assertSessionHasNoErrors();

        $album->refresh();

        $this->assertNull(
            $album->cover_image
        );

        Storage::disk('public')->assertMissing(
            $coverPath
        );
    }

    public function test_admin_can_upload_gallery_media(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $album = $this->album();

        $image = UploadedFile::fake()
            ->image(
                'gallery.jpg',
                1200,
                800
            );

        $response = $this
            ->actingAs($admin)
            ->post(
                route(
                    'admin.gallery-media.store',
                    $album
                ),
                [
                    'image' => $image,
                    'caption' => 'Latihan bersama.',
                    'sort_order' => 2,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.gallery-albums.edit',
                $album
            )
        );

        $response->assertSessionHas('success');

        $media = GalleryMedia::query()
            ->where('album_id', $album->id)
            ->firstOrFail();

        $this->assertSame(
            GalleryMedia::TYPE_IMAGE,
            $media->type
        );

        $this->assertSame(
            'Latihan bersama.',
            $media->caption
        );

        $this->assertSame(
            2,
            $media->sort_order
        );

        Storage::disk('public')->assertExists(
            $media->file_path
        );
    }

    public function test_admin_can_update_gallery_media_metadata(): void
    {
        $admin = $this->admin();
        $album = $this->album();
        $media = $this->media($album);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.gallery-media.update',
                    [
                        $album,
                        $media,
                    ]
                ),
                [
                    'caption' => 'Caption diperbarui.',
                    'sort_order' => 5,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.gallery-albums.edit',
                $album
            )
        );

        $media->refresh();

        $this->assertSame(
            'Caption diperbarui.',
            $media->caption
        );

        $this->assertSame(
            5,
            $media->sort_order
        );
    }

    public function test_media_from_different_album_cannot_be_updated(): void
    {
        $admin = $this->admin();

        $firstAlbum = $this->album([
            'title' => 'Album Pertama',
            'slug' => 'album-pertama',
        ]);

        $secondAlbum = $this->album([
            'title' => 'Album Kedua',
            'slug' => 'album-kedua',
        ]);

        $media = $this->media($firstAlbum);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.gallery-media.update',
                    [
                        $secondAlbum,
                        $media,
                    ]
                ),
                [
                    'caption' => 'Manipulasi',
                    'sort_order' => 99,
                ]
            );

        $response->assertNotFound();

        $media->refresh();

        $this->assertNotSame(
            'Manipulasi',
            $media->caption
        );
    }

    public function test_admin_can_delete_gallery_media_and_file(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $album = $this->album();

        $filePath = 'gallery/media/delete-me.jpg';

        Storage::disk('public')->put(
            $filePath,
            'image-content'
        );

        $media = $this->media(
            $album,
            [
                'file_path' => $filePath,
            ]
        );

        $mediaId = $media->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.gallery-media.destroy',
                    [
                        $album,
                        $media,
                    ]
                )
            );

        $response->assertRedirect(
            route(
                'admin.gallery-albums.edit',
                $album
            )
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseMissing(
            'gallery_media',
            [
                'id' => $mediaId,
            ]
        );

        Storage::disk('public')->assertMissing(
            $filePath
        );
    }

    public function test_media_from_different_album_cannot_be_deleted(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $firstAlbum = $this->album([
            'title' => 'Album A',
            'slug' => 'album-a',
        ]);

        $secondAlbum = $this->album([
            'title' => 'Album B',
            'slug' => 'album-b',
        ]);

        $filePath = 'gallery/media/protected.jpg';

        Storage::disk('public')->put(
            $filePath,
            'image-content'
        );

        $media = $this->media(
            $firstAlbum,
            [
                'file_path' => $filePath,
            ]
        );

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.gallery-media.destroy',
                    [
                        $secondAlbum,
                        $media,
                    ]
                )
            );

        $response->assertNotFound();

        $this->assertDatabaseHas(
            'gallery_media',
            [
                'id' => $media->id,
            ]
        );

        Storage::disk('public')->assertExists(
            $filePath
        );
    }

    public function test_soft_delete_album_keeps_media_cover_and_files(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $coverPath = 'gallery/albums/keep-cover.jpg';
        $mediaPath = 'gallery/media/keep-media.jpg';

        Storage::disk('public')->put(
            $coverPath,
            'cover-content'
        );

        Storage::disk('public')->put(
            $mediaPath,
            'media-content'
        );

        $album = $this->album([
            'cover_image' => $coverPath,
        ]);

        $media = $this->media(
            $album,
            [
                'file_path' => $mediaPath,
            ]
        );

        $albumId = $album->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.gallery-albums.destroy',
                    $album
                )
            );

        $response->assertRedirect(
            route('admin.gallery-albums.index')
        );

        $response->assertSessionHas('success');

        $this->assertSoftDeleted(
            'gallery_albums',
            [
                'id' => $albumId,
            ]
        );

        $this->assertDatabaseHas(
            'gallery_media',
            [
                'id' => $media->id,
                'album_id' => $albumId,
            ]
        );

        Storage::disk('public')->assertExists(
            $coverPath
        );

        Storage::disk('public')->assertExists(
            $mediaPath
        );
    }
}
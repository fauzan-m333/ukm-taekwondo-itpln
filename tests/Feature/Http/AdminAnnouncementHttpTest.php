<?php

namespace Tests\Feature\Http;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAnnouncementHttpTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function announcement(
        User $creator,
        array $overrides = []
    ): Announcement {
        return Announcement::create(
            array_merge([
                'title' => 'Berita UKM Taekwondo',
                'slug' => 'berita-ukm-taekwondo',
                'content' => 'Isi berita UKM Taekwondo ITPLN.',
                'cover_image' => null,
                'is_published' => false,
                'published_at' => null,
                'created_by' => $creator->id,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_announcement_admin_page(): void
    {
        $response = $this->get(
            route('admin.announcements.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_announcement_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.announcements.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_announcement_list(): void
    {
        $admin = $this->admin();

        $announcement = $this->announcement($admin);

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.announcements.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.announcements.index'
        );

        $response->assertSee(
            $announcement->title
        );
    }

    public function test_admin_can_create_draft_announcement(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Berita Baru',
                    'content' => 'Isi berita baru.',
                    'is_published' => 0,

                    // Harus dibersihkan karena status draft.
                    'published_at' => '2026-09-14 10:00',
                ]
            );

        $announcement = Announcement::query()
            ->where('title', 'Berita Baru')
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.announcements.edit',
                $announcement
            )
        );

        $response->assertSessionHas('success');

        $this->assertFalse(
            $announcement->is_published
        );

        $this->assertNull(
            $announcement->published_at
        );

        $this->assertSame(
            'berita-baru',
            $announcement->slug
        );

        $this->assertSame(
            $admin->id,
            $announcement->created_by
        );
    }

    public function test_published_announcement_requires_published_at(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.announcements.create')
            )
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Berita Publik',
                    'content' => 'Isi berita.',
                    'is_published' => 1,
                    'published_at' => null,
                ]
            );

        $response->assertRedirect(
            route('admin.announcements.create')
        );

        $response->assertSessionHasErrors(
            'published_at'
        );

        $this->assertDatabaseMissing(
            'announcements',
            [
                'title' => 'Berita Publik',
            ]
        );
    }

    public function test_published_announcement_is_available_through_published_scope(): void
    {
        Carbon::setTestNow(
            Carbon::parse(
                '2026-09-14 10:00:00',
                'Asia/Jakarta'
            )
        );

        $admin = $this->admin();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Berita Hari Ini',
                    'content' => 'Berita sudah boleh ditampilkan.',
                    'is_published' => 1,
                    'published_at' => '2026-09-14 09:00',
                ]
            )
            ->assertSessionHasNoErrors();

        $announcement = Announcement::query()
            ->where('title', 'Berita Hari Ini')
            ->firstOrFail();

        $this->assertTrue(
            $announcement->is_published
        );

        $this->assertTrue(
            Announcement::published()
                ->whereKey($announcement->id)
                ->exists()
        );
    }

    public function test_future_scheduled_announcement_is_not_yet_public(): void
    {
        Carbon::setTestNow(
            Carbon::parse(
                '2026-09-14 10:00:00',
                'Asia/Jakarta'
            )
        );

        $admin = $this->admin();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Berita Terjadwal',
                    'content' => 'Berita untuk masa depan.',
                    'is_published' => 1,
                    'published_at' => '2026-09-15 08:00',
                ]
            )
            ->assertSessionHasNoErrors();

        $announcement = Announcement::query()
            ->where('title', 'Berita Terjadwal')
            ->firstOrFail();

        $this->assertTrue(
            $announcement->is_published
        );

        $this->assertFalse(
            Announcement::published()
                ->whereKey($announcement->id)
                ->exists()
        );
    }

    public function test_duplicate_title_generates_unique_slug(): void
    {
        $admin = $this->admin();

        $this->announcement(
            $admin,
            [
                'title' => 'Prestasi Taekwondo',
                'slug' => 'prestasi-taekwondo',
            ]
        );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Prestasi Taekwondo',
                    'content' => 'Berita kedua.',
                    'is_published' => 0,
                ]
            )
            ->assertSessionHasNoErrors();

        $secondAnnouncement = Announcement::query()
            ->where('slug', 'prestasi-taekwondo-2')
            ->firstOrFail();

        $this->assertSame(
            'Prestasi Taekwondo',
            $secondAnnouncement->title
        );
    }

    public function test_slug_and_creator_cannot_be_injected(): void
    {
        $admin = $this->admin();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Berita Aman',
                    'content' => 'Isi berita aman.',
                    'is_published' => 0,

                    // Field ini tidak boleh dipercaya.
                    'slug' => 'slug-palsu',
                    'created_by' => 999999,
                ]
            )
            ->assertSessionHasNoErrors();

        $announcement = Announcement::query()
            ->where('title', 'Berita Aman')
            ->firstOrFail();

        $this->assertSame(
            'berita-aman',
            $announcement->slug
        );

        $this->assertSame(
            $admin->id,
            $announcement->created_by
        );
    }

    public function test_admin_can_update_announcement(): void
    {
        $admin = $this->admin();

        $announcement = $this->announcement($admin);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.announcements.update',
                    $announcement
                ),
                [
                    'title' => 'Berita UKM Revisi',
                    'content' => 'Isi berita telah diperbarui.',
                    'is_published' => 0,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.announcements.edit',
                $announcement
            )
        );

        $response->assertSessionHas('success');

        $announcement->refresh();

        $this->assertSame(
            'Berita UKM Revisi',
            $announcement->title
        );

        $this->assertSame(
            'berita-ukm-revisi',
            $announcement->slug
        );

        $this->assertSame(
            'Isi berita telah diperbarui.',
            $announcement->content
        );

        $this->assertSame(
            $admin->id,
            $announcement->created_by
        );
    }

    public function test_admin_can_upload_announcement_cover(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $cover = UploadedFile::fake()
            ->image(
                'cover.jpg',
                1200,
                630
            );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.announcements.store'),
                [
                    'title' => 'Berita Dengan Cover',
                    'content' => 'Isi berita.',
                    'is_published' => 0,
                    'cover_image' => $cover,
                ]
            )
            ->assertSessionHasNoErrors();

        $announcement = Announcement::query()
            ->where('title', 'Berita Dengan Cover')
            ->firstOrFail();

        $this->assertNotNull(
            $announcement->cover_image
        );

        Storage::disk('public')->assertExists(
            $announcement->cover_image
        );
    }

    public function test_replacing_cover_deletes_old_cover(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $oldCover = 'announcements/covers/old-cover.jpg';

        Storage::disk('public')->put(
            $oldCover,
            'old-cover-content'
        );

        $announcement = $this->announcement(
            $admin,
            [
                'cover_image' => $oldCover,
            ]
        );

        $newCover = UploadedFile::fake()
            ->image(
                'new-cover.jpg',
                1200,
                630
            );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.announcements.update',
                    $announcement
                ),
                [
                    'title' => $announcement->title,
                    'content' => $announcement->content,
                    'is_published' => 0,
                    'cover_image' => $newCover,
                ]
            );

        $response->assertSessionHasNoErrors();

        $announcement->refresh();

        Storage::disk('public')->assertMissing(
            $oldCover
        );

        Storage::disk('public')->assertExists(
            $announcement->cover_image
        );

        $this->assertNotSame(
            $oldCover,
            $announcement->cover_image
        );
    }

    public function test_admin_can_remove_existing_cover(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $coverPath = 'announcements/covers/cover.jpg';

        Storage::disk('public')->put(
            $coverPath,
            'cover-content'
        );

        $announcement = $this->announcement(
            $admin,
            [
                'cover_image' => $coverPath,
            ]
        );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.announcements.update',
                    $announcement
                ),
                [
                    'title' => $announcement->title,
                    'content' => $announcement->content,
                    'is_published' => 0,
                    'remove_cover' => 1,
                ]
            );

        $response->assertSessionHasNoErrors();

        $announcement->refresh();

        $this->assertNull(
            $announcement->cover_image
        );

        Storage::disk('public')->assertMissing(
            $coverPath
        );
    }

    public function test_soft_delete_keeps_cover_file(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $coverPath = 'announcements/covers/keep-cover.jpg';

        Storage::disk('public')->put(
            $coverPath,
            'cover-content'
        );

        $announcement = $this->announcement(
            $admin,
            [
                'cover_image' => $coverPath,
            ]
        );

        $announcementId = $announcement->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.announcements.destroy',
                    $announcement
                )
            );

        $response->assertRedirect(
            route('admin.announcements.index')
        );

        $response->assertSessionHas('success');

        $this->assertSoftDeleted(
            'announcements',
            [
                'id' => $announcementId,
            ]
        );

        Storage::disk('public')->assertExists(
            $coverPath
        );
    }
}
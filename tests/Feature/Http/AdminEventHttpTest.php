<?php

namespace Tests\Feature\Http;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEventHttpTest extends TestCase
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

    private function event(
        User $creator,
        array $overrides = []
    ): Event {
        return Event::create(
            array_merge([
                'title' => 'Kejuaraan Taekwondo',
                'slug' => 'kejuaraan-taekwondo',
                'description' => 'Kegiatan UKM Taekwondo ITPLN.',
                'location' => 'GOR ITPLN',
                'date_start' => '2026-10-01 08:00:00',
                'date_end' => '2026-10-01 18:00:00',
                'cancelled_at' => null,
                'created_by' => $creator->id,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_event_admin_page(): void
    {
        $response = $this->get(
            route('admin.events.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_event_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.events.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_event_list(): void
    {
        $admin = $this->admin();

        $event = $this->event($admin);

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.events.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.events.index'
        );

        $response->assertSee(
            $event->title
        );

        $response->assertSee(
            $event->location
        );
    }

    public function test_admin_can_create_event(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.events.store'),
                [
                    'title' => 'Turnamen Internal ITPLN',
                    'description' => 'Turnamen internal anggota.',
                    'location' => 'GOR ITPLN',
                    'date_start' => '2026-10-10 08:00',
                    'date_end' => '2026-10-10 17:00',
                ]
            );

        $event = Event::query()
            ->where('title', 'Turnamen Internal ITPLN')
            ->firstOrFail();

        $response->assertRedirect(
            route('admin.events.edit', $event)
        );

        $response->assertSessionHas('success');

        $this->assertSame(
            'turnamen-internal-itpln',
            $event->slug
        );

        $this->assertSame(
            $admin->id,
            $event->created_by
        );

        $this->assertNull(
            $event->cancelled_at
        );
    }

    public function test_duplicate_event_title_generates_unique_slug(): void
    {
        $admin = $this->admin();

        $this->event(
            $admin,
            [
                'title' => 'Kejuaraan Nasional',
                'slug' => 'kejuaraan-nasional',
            ]
        );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.events.store'),
                [
                    'title' => 'Kejuaraan Nasional',
                    'location' => 'Jakarta',
                    'date_start' => '2026-11-01 08:00',
                    'date_end' => '2026-11-01 18:00',
                ]
            )
            ->assertSessionHasNoErrors();

        $secondEvent = Event::query()
            ->where('slug', 'kejuaraan-nasional-2')
            ->firstOrFail();

        $this->assertSame(
            'Kejuaraan Nasional',
            $secondEvent->title
        );
    }

    public function test_invalid_event_date_range_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.events.create')
            )
            ->post(
                route('admin.events.store'),
                [
                    'title' => 'Tanggal Salah',
                    'date_start' => '2026-10-10 18:00',
                    'date_end' => '2026-10-10 08:00',
                ]
            );

        $response->assertRedirect(
            route('admin.events.create')
        );

        $response->assertSessionHasErrors(
            'date_end'
        );

        $this->assertDatabaseMissing(
            'events',
            [
                'title' => 'Tanggal Salah',
            ]
        );
    }

    public function test_status_and_cancellation_cannot_be_injected_during_creation(): void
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
                route('admin.events.store'),
                [
                    'title' => 'Event Masa Depan',
                    'location' => 'ITPLN',
                    'date_start' => '2026-10-01 08:00',
                    'date_end' => '2026-10-01 18:00',

                    // Harus diabaikan.
                    'status' => Event::STATUS_CANCELLED,
                    'cancelled_at' => now(),
                    'created_by' => 999999,
                    'slug' => 'slug-palsu',
                ]
            )
            ->assertSessionHasNoErrors();

        $event = Event::query()
            ->where('title', 'Event Masa Depan')
            ->firstOrFail();

        $this->assertNull(
            $event->cancelled_at
        );

        $this->assertSame(
            $admin->id,
            $event->created_by
        );

        $this->assertSame(
            'event-masa-depan',
            $event->slug
        );

        $this->assertSame(
            Event::STATUS_UPCOMING,
            $event->status
        );
    }

    public function test_admin_can_update_event(): void
    {
        $admin = $this->admin();

        $event = $this->event($admin);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.events.update',
                    $event
                ),
                [
                    'title' => 'Kejuaraan Taekwondo Revisi',
                    'description' => 'Deskripsi yang diperbarui.',
                    'location' => 'GOR Baru',
                    'date_start' => '2026-10-02 09:00',
                    'date_end' => '2026-10-02 19:00',
                ]
            );

        $response->assertRedirect(
            route(
                'admin.events.edit',
                $event
            )
        );

        $response->assertSessionHas('success');

        $event->refresh();

        $this->assertSame(
            'Kejuaraan Taekwondo Revisi',
            $event->title
        );

        $this->assertSame(
            'kejuaraan-taekwondo-revisi',
            $event->slug
        );

        $this->assertSame(
            'GOR Baru',
            $event->location
        );

        $this->assertSame(
            $admin->id,
            $event->created_by
        );
    }

    public function test_admin_can_upload_event_banner(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $banner = UploadedFile::fake()
            ->image(
                'banner.jpg',
                1200,
                600
            );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.events.store'),
                [
                    'title' => 'Event Dengan Banner',
                    'location' => 'ITPLN',
                    'date_start' => '2026-10-10 08:00',
                    'date_end' => '2026-10-10 18:00',
                    'banner_image' => $banner,
                ]
            )
            ->assertSessionHasNoErrors();

        $event = Event::query()
            ->where('title', 'Event Dengan Banner')
            ->firstOrFail();

        $this->assertNotNull(
            $event->banner_image
        );

        Storage::disk('public')->assertExists(
            $event->banner_image
        );
    }

    public function test_replacing_banner_deletes_old_banner(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $oldBanner = 'events/banners/old-banner.jpg';

        Storage::disk('public')->put(
            $oldBanner,
            'old-banner'
        );

        $event = $this->event(
            $admin,
            [
                'banner_image' => $oldBanner,
            ]
        );

        $newBanner = UploadedFile::fake()
            ->image(
                'new-banner.jpg',
                1200,
                600
            );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.events.update',
                    $event
                ),
                [
                    'title' => $event->title,
                    'description' => $event->description,
                    'location' => $event->location,
                    'date_start' => $event
                        ->date_start
                        ->format('Y-m-d H:i'),
                    'date_end' => $event
                        ->date_end
                        ->format('Y-m-d H:i'),
                    'banner_image' => $newBanner,
                ]
            );

        $response->assertSessionHasNoErrors();

        $event->refresh();

        Storage::disk('public')->assertMissing(
            $oldBanner
        );

        Storage::disk('public')->assertExists(
            $event->banner_image
        );

        $this->assertNotSame(
            $oldBanner,
            $event->banner_image
        );
    }

    public function test_admin_can_remove_existing_banner(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $bannerPath = 'events/banners/banner.jpg';

        Storage::disk('public')->put(
            $bannerPath,
            'banner-content'
        );

        $event = $this->event(
            $admin,
            [
                'banner_image' => $bannerPath,
            ]
        );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.events.update',
                    $event
                ),
                [
                    'title' => $event->title,
                    'description' => $event->description,
                    'location' => $event->location,
                    'date_start' => $event
                        ->date_start
                        ->format('Y-m-d H:i'),
                    'date_end' => $event
                        ->date_end
                        ->format('Y-m-d H:i'),
                    'remove_banner' => 1,
                ]
            );

        $response->assertSessionHasNoErrors();

        $event->refresh();

        $this->assertNull(
            $event->banner_image
        );

        Storage::disk('public')->assertMissing(
            $bannerPath
        );
    }

    public function test_admin_can_cancel_and_restore_event(): void
    {
        Carbon::setTestNow(
            Carbon::parse(
                '2026-09-14 10:00:00',
                'Asia/Jakarta'
            )
        );

        $admin = $this->admin();

        $event = $this->event(
            $admin,
            [
                'date_start' => '2026-10-01 08:00:00',
                'date_end' => '2026-10-01 18:00:00',
            ]
        );

        $this->assertSame(
            Event::STATUS_UPCOMING,
            $event->status
        );

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.events.cancel',
                    $event
                )
            );

        $response->assertRedirect(
            route(
                'admin.events.edit',
                $event
            )
        );

        $event->refresh();

        $this->assertNotNull(
            $event->cancelled_at
        );

        $this->assertSame(
            Event::STATUS_CANCELLED,
            $event->status
        );

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.events.restore',
                    $event
                )
            );

        $response->assertRedirect(
            route(
                'admin.events.edit',
                $event
            )
        );

        $event->refresh();

        $this->assertNull(
            $event->cancelled_at
        );

        $this->assertSame(
            Event::STATUS_UPCOMING,
            $event->status
        );
    }

    public function test_deleting_event_uses_soft_delete_and_keeps_banner(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $bannerPath = 'events/banners/keep-banner.jpg';

        Storage::disk('public')->put(
            $bannerPath,
            'banner-content'
        );

        $event = $this->event(
            $admin,
            [
                'banner_image' => $bannerPath,
            ]
        );

        $eventId = $event->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.events.destroy',
                    $event
                )
            );

        $response->assertRedirect(
            route('admin.events.index')
        );

        $response->assertSessionHas('success');

        $this->assertSoftDeleted(
            'events',
            [
                'id' => $eventId,
            ]
        );

        Storage::disk('public')->assertExists(
            $bannerPath
        );
    }
}

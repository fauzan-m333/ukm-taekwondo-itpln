<?php

namespace Tests\Feature\Http;

use App\Models\Athlete;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAthleteHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function athlete(
        array $overrides = []
    ): Athlete {
        return Athlete::create(
            array_merge([
                'name' => 'Fauzan Mubarak',
                'slug' => 'fauzan-mubarak',
                'photo' => null,
                'belt_level' => 'Sabuk Hitam',
                'gender' => 'L',
                'join_date' => '2025-01-10',
                'status' => Athlete::STATUS_ACTIVE,
                'bio' => 'Atlet UKM Taekwondo ITPLN.',
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_athlete_admin_page(): void
    {
        $response = $this->get(
            route('admin.athletes.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_athlete_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.athletes.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_athlete_list(): void
    {
        $admin = $this->admin();

        $athlete = $this->athlete();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.athletes.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.athletes.index'
        );

        $response->assertSee(
            $athlete->name
        );

        $response->assertSee(
            $athlete->belt_level
        );
    }

    public function test_admin_can_create_athlete(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.athletes.store'),
                [
                    'name' => 'Budi Santoso',
                    'belt_level' => 'Sabuk Merah',
                    'gender' => 'L',
                    'join_date' => '2026-01-15',
                    'status' => Athlete::STATUS_ACTIVE,
                    'bio' => 'Atlet baru.',
                ]
            );

        $athlete = Athlete::query()
            ->where('name', 'Budi Santoso')
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.athletes.edit',
                $athlete
            )
        );

        $response->assertSessionHas('success');

        $this->assertSame(
            'budi-santoso',
            $athlete->slug
        );

        $this->assertSame(
            Athlete::STATUS_ACTIVE,
            $athlete->status
        );

        $this->assertSame(
            'L',
            $athlete->gender
        );
    }

    public function test_invalid_athlete_status_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.athletes.create')
            )
            ->post(
                route('admin.athletes.store'),
                [
                    'name' => 'Atlet Invalid',
                    'status' => 'unknown',
                ]
            );

        $response->assertRedirect(
            route('admin.athletes.create')
        );

        $response->assertSessionHasErrors(
            'status'
        );

        $this->assertDatabaseMissing(
            'athletes',
            [
                'name' => 'Atlet Invalid',
            ]
        );
    }

    public function test_invalid_gender_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.athletes.create')
            )
            ->post(
                route('admin.athletes.store'),
                [
                    'name' => 'Atlet Gender Invalid',
                    'gender' => 'X',
                    'status' => Athlete::STATUS_ACTIVE,
                ]
            );

        $response->assertRedirect(
            route('admin.athletes.create')
        );

        $response->assertSessionHasErrors(
            'gender'
        );

        $this->assertDatabaseMissing(
            'athletes',
            [
                'name' => 'Atlet Gender Invalid',
            ]
        );
    }

    public function test_duplicate_name_generates_unique_slug(): void
    {
        $admin = $this->admin();

        $this->athlete([
            'name' => 'Ahmad Maulana',
            'slug' => 'ahmad-maulana',
        ]);

        $this
            ->actingAs($admin)
            ->post(
                route('admin.athletes.store'),
                [
                    'name' => 'Ahmad Maulana',
                    'status' => Athlete::STATUS_ACTIVE,
                ]
            )
            ->assertSessionHasNoErrors();

        $secondAthlete = Athlete::query()
            ->where('slug', 'ahmad-maulana-2')
            ->firstOrFail();

        $this->assertSame(
            'Ahmad Maulana',
            $secondAthlete->name
        );
    }

    public function test_slug_cannot_be_injected_from_request(): void
    {
        $admin = $this->admin();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.athletes.store'),
                [
                    'name' => 'Siti Rahma',
                    'status' => Athlete::STATUS_ACTIVE,

                    // Harus diabaikan.
                    'slug' => 'slug-palsu',
                ]
            )
            ->assertSessionHasNoErrors();

        $athlete = Athlete::query()
            ->where('name', 'Siti Rahma')
            ->firstOrFail();

        $this->assertSame(
            'siti-rahma',
            $athlete->slug
        );
    }

    public function test_admin_can_update_athlete_and_change_status_to_alumni(): void
    {
        $admin = $this->admin();

        $athlete = $this->athlete();

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.athletes.update',
                    $athlete
                ),
                [
                    'name' => 'Fauzan Mubarak Revisi',
                    'belt_level' => 'Sabuk Hitam DAN I',
                    'gender' => 'L',
                    'join_date' => '2025-01-10',
                    'status' => Athlete::STATUS_ALUMNI,
                    'bio' => 'Alumni UKM Taekwondo.',
                ]
            );

        $response->assertRedirect(
            route(
                'admin.athletes.edit',
                $athlete
            )
        );

        $response->assertSessionHas('success');

        $athlete->refresh();

        $this->assertSame(
            'Fauzan Mubarak Revisi',
            $athlete->name
        );

        $this->assertSame(
            'fauzan-mubarak-revisi',
            $athlete->slug
        );

        $this->assertSame(
            Athlete::STATUS_ALUMNI,
            $athlete->status
        );

        $this->assertSame(
            'Sabuk Hitam DAN I',
            $athlete->belt_level
        );
    }

    public function test_admin_can_upload_athlete_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $photo = UploadedFile::fake()
            ->image(
                'athlete.jpg',
                600,
                800
            );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.athletes.store'),
                [
                    'name' => 'Atlet Dengan Foto',
                    'status' => Athlete::STATUS_ACTIVE,
                    'photo' => $photo,
                ]
            )
            ->assertSessionHasNoErrors();

        $athlete = Athlete::query()
            ->where('name', 'Atlet Dengan Foto')
            ->firstOrFail();

        $this->assertNotNull(
            $athlete->photo
        );

        Storage::disk('public')->assertExists(
            $athlete->photo
        );
    }

    public function test_replacing_photo_deletes_old_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $oldPhoto = 'athletes/photos/old-photo.jpg';

        Storage::disk('public')->put(
            $oldPhoto,
            'old-photo-content'
        );

        $athlete = $this->athlete([
            'photo' => $oldPhoto,
        ]);

        $newPhoto = UploadedFile::fake()
            ->image(
                'new-photo.jpg',
                600,
                800
            );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.athletes.update',
                    $athlete
                ),
                [
                    'name' => $athlete->name,
                    'belt_level' => $athlete->belt_level,
                    'gender' => $athlete->gender,
                    'join_date' => $athlete
                        ->join_date
                        ->format('Y-m-d'),
                    'status' => $athlete->status,
                    'bio' => $athlete->bio,
                    'photo' => $newPhoto,
                ]
            );

        $response->assertSessionHasNoErrors();

        $athlete->refresh();

        Storage::disk('public')->assertMissing(
            $oldPhoto
        );

        Storage::disk('public')->assertExists(
            $athlete->photo
        );

        $this->assertNotSame(
            $oldPhoto,
            $athlete->photo
        );
    }

    public function test_admin_can_remove_existing_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $photoPath = 'athletes/photos/photo.jpg';

        Storage::disk('public')->put(
            $photoPath,
            'photo-content'
        );

        $athlete = $this->athlete([
            'photo' => $photoPath,
        ]);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.athletes.update',
                    $athlete
                ),
                [
                    'name' => $athlete->name,
                    'belt_level' => $athlete->belt_level,
                    'gender' => $athlete->gender,
                    'join_date' => $athlete
                        ->join_date
                        ->format('Y-m-d'),
                    'status' => $athlete->status,
                    'bio' => $athlete->bio,
                    'remove_photo' => 1,
                ]
            );

        $response->assertSessionHasNoErrors();

        $athlete->refresh();

        $this->assertNull(
            $athlete->photo
        );

        Storage::disk('public')->assertMissing(
            $photoPath
        );
    }

    public function test_soft_delete_keeps_athlete_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();

        $photoPath = 'athletes/photos/keep-photo.jpg';

        Storage::disk('public')->put(
            $photoPath,
            'photo-content'
        );

        $athlete = $this->athlete([
            'photo' => $photoPath,
        ]);

        $athleteId = $athlete->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.athletes.destroy',
                    $athlete
                )
            );

        $response->assertRedirect(
            route('admin.athletes.index')
        );

        $response->assertSessionHas('success');

        $this->assertSoftDeleted(
            'athletes',
            [
                'id' => $athleteId,
            ]
        );

        Storage::disk('public')->assertExists(
            $photoPath
        );
    }
}
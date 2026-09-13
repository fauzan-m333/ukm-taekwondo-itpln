<?php

namespace Tests\Feature\Http;

use App\Models\Achievement;
use App\Models\Athlete;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAchievementHttpTest extends TestCase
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
                'name' => 'Atlet Prestasi',
                'slug' => 'atlet-prestasi',
                'photo' => null,
                'belt_level' => 'Sabuk Hitam',
                'gender' => 'L',
                'join_date' => '2025-01-01',
                'status' => Athlete::STATUS_ACTIVE,
                'bio' => null,
            ], $overrides)
        );
    }

    private function achievement(
        Athlete $athlete,
        array $overrides = []
    ): Achievement {
        return Achievement::create(
            array_merge([
                'athlete_id' => $athlete->id,
                'type' => Achievement::TYPE_INDIVIDUAL,
                'title' => 'Juara 1 Kyorugi',
                'level' => Achievement::LEVEL_NASIONAL,
                'category' => 'Kyorugi',
                'year' => 2026,
                'description' => 'Prestasi atlet.',
                'image' => null,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_achievement_admin_page(): void
    {
        $response = $this->get(
            route('admin.achievements.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_achievement_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.achievements.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_achievement_list(): void
    {
        $admin = $this->admin();
        $athlete = $this->athlete();
        $achievement = $this->achievement($athlete);

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.achievements.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.achievements.index'
        );

        $response->assertSee(
            $achievement->title
        );

        $response->assertSee(
            $athlete->name
        );
    }

    public function test_admin_can_create_individual_achievement(): void
    {
        $admin = $this->admin();
        $athlete = $this->athlete();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'athlete_id' => $athlete->id,
                    'title' => 'Juara 1 Poomsae',
                    'level' => Achievement::LEVEL_NASIONAL,
                    'category' => 'Poomsae',
                    'year' => 2026,
                    'description' => 'Prestasi individu.',
                ]
            );

        $achievement = Achievement::query()
            ->where('title', 'Juara 1 Poomsae')
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.achievements.edit',
                $achievement
            )
        );

        $response->assertSessionHas('success');

        $this->assertSame(
            Achievement::TYPE_INDIVIDUAL,
            $achievement->type
        );

        $this->assertSame(
            $athlete->id,
            $achievement->athlete_id
        );
    }

    public function test_individual_achievement_requires_athlete(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.achievements.create')
            )
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'title' => 'Prestasi Tanpa Atlet',
                    'level' => Achievement::LEVEL_DAERAH,
                    'year' => 2026,
                ]
            );

        $response->assertRedirect(
            route('admin.achievements.create')
        );

        $response->assertSessionHasErrors(
            'athlete_id'
        );

        $this->assertDatabaseMissing(
            'achievements',
            [
                'title' => 'Prestasi Tanpa Atlet',
            ]
        );
    }

    public function test_team_achievement_cannot_have_athlete(): void
    {
        $admin = $this->admin();
        $athlete = $this->athlete();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.achievements.create')
            )
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_TEAM,
                    'athlete_id' => $athlete->id,
                    'title' => 'Juara Umum Tim',
                    'level' => Achievement::LEVEL_NASIONAL,
                    'year' => 2026,
                ]
            );

        $response->assertRedirect(
            route('admin.achievements.create')
        );

        $response->assertSessionHasErrors(
            'athlete_id'
        );

        $this->assertDatabaseMissing(
            'achievements',
            [
                'title' => 'Juara Umum Tim',
            ]
        );
    }

    public function test_team_achievement_can_be_created_without_athlete(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_TEAM,
                    'title' => 'Juara Umum UKM Taekwondo',
                    'level' => Achievement::LEVEL_KAMPUS,
                    'category' => 'Tim',
                    'year' => 2026,
                ]
            );

        $achievement = Achievement::query()
            ->where(
                'title',
                'Juara Umum UKM Taekwondo'
            )
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.achievements.edit',
                $achievement
            )
        );

        $this->assertSame(
            Achievement::TYPE_TEAM,
            $achievement->type
        );

        $this->assertNull(
            $achievement->athlete_id
        );
    }

    public function test_soft_deleted_athlete_cannot_be_used_for_new_achievement(): void
    {
        $admin = $this->admin();

        $athlete = $this->athlete();

        $athlete->delete();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.achievements.create')
            )
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'athlete_id' => $athlete->id,
                    'title' => 'Prestasi Atlet Terhapus',
                    'level' => Achievement::LEVEL_DAERAH,
                    'year' => 2026,
                ]
            );

        $response->assertRedirect(
            route('admin.achievements.create')
        );

        $response->assertSessionHasErrors(
            'athlete_id'
        );

        $this->assertDatabaseMissing(
            'achievements',
            [
                'title' => 'Prestasi Atlet Terhapus',
            ]
        );
    }

    public function test_invalid_achievement_level_is_rejected(): void
    {
        $admin = $this->admin();
        $athlete = $this->athlete();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.achievements.create')
            )
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'athlete_id' => $athlete->id,
                    'title' => 'Prestasi Level Invalid',
                    'level' => 'dunia-palsu',
                    'year' => 2026,
                ]
            );

        $response->assertRedirect(
            route('admin.achievements.create')
        );

        $response->assertSessionHasErrors(
            'level'
        );

        $this->assertDatabaseMissing(
            'achievements',
            [
                'title' => 'Prestasi Level Invalid',
            ]
        );
    }

    public function test_admin_can_update_individual_achievement_to_team(): void
    {
        $admin = $this->admin();
        $athlete = $this->athlete();

        $achievement = $this->achievement(
            $athlete
        );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.achievements.update',
                    $achievement
                ),
                [
                    'type' => Achievement::TYPE_TEAM,
                    'title' => 'Juara Umum Tim Revisi',
                    'level' => Achievement::LEVEL_INTERNASIONAL,
                    'category' => 'Tim',
                    'year' => 2026,
                    'description' => 'Prestasi tim.',
                ]
            );

        $response->assertRedirect(
            route(
                'admin.achievements.edit',
                $achievement
            )
        );

        $response->assertSessionHas('success');

        $achievement->refresh();

        $this->assertSame(
            Achievement::TYPE_TEAM,
            $achievement->type
        );

        $this->assertNull(
            $achievement->athlete_id
        );

        $this->assertSame(
            Achievement::LEVEL_INTERNASIONAL,
            $achievement->level
        );
    }

    public function test_admin_can_upload_achievement_image(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $athlete = $this->athlete();

        $image = UploadedFile::fake()
            ->image(
                'prestasi.jpg',
                1200,
                800
            );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.achievements.store'),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'athlete_id' => $athlete->id,
                    'title' => 'Prestasi Dengan Gambar',
                    'level' => Achievement::LEVEL_NASIONAL,
                    'year' => 2026,
                    'image' => $image,
                ]
            )
            ->assertSessionHasNoErrors();

        $achievement = Achievement::query()
            ->where(
                'title',
                'Prestasi Dengan Gambar'
            )
            ->firstOrFail();

        $this->assertNotNull(
            $achievement->image
        );

        Storage::disk('public')->assertExists(
            $achievement->image
        );
    }

    public function test_replacing_image_deletes_old_image(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $athlete = $this->athlete();

        $oldImage = 'achievements/images/old.jpg';

        Storage::disk('public')->put(
            $oldImage,
            'old-image-content'
        );

        $achievement = $this->achievement(
            $athlete,
            [
                'image' => $oldImage,
            ]
        );

        $newImage = UploadedFile::fake()
            ->image(
                'new.jpg',
                1200,
                800
            );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.achievements.update',
                    $achievement
                ),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'athlete_id' => $athlete->id,
                    'title' => $achievement->title,
                    'level' => $achievement->level,
                    'category' => $achievement->category,
                    'year' => $achievement->year,
                    'description' => $achievement->description,
                    'image' => $newImage,
                ]
            );

        $response->assertSessionHasNoErrors();

        $achievement->refresh();

        Storage::disk('public')->assertMissing(
            $oldImage
        );

        Storage::disk('public')->assertExists(
            $achievement->image
        );

        $this->assertNotSame(
            $oldImage,
            $achievement->image
        );
    }

    public function test_admin_can_remove_existing_image(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $athlete = $this->athlete();

        $imagePath = 'achievements/images/remove.jpg';

        Storage::disk('public')->put(
            $imagePath,
            'image-content'
        );

        $achievement = $this->achievement(
            $athlete,
            [
                'image' => $imagePath,
            ]
        );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.achievements.update',
                    $achievement
                ),
                [
                    'type' => Achievement::TYPE_INDIVIDUAL,
                    'athlete_id' => $athlete->id,
                    'title' => $achievement->title,
                    'level' => $achievement->level,
                    'category' => $achievement->category,
                    'year' => $achievement->year,
                    'description' => $achievement->description,
                    'remove_image' => 1,
                ]
            );

        $response->assertSessionHasNoErrors();

        $achievement->refresh();

        $this->assertNull(
            $achievement->image
        );

        Storage::disk('public')->assertMissing(
            $imagePath
        );
    }

    public function test_soft_delete_keeps_achievement_image(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $athlete = $this->athlete();

        $imagePath = 'achievements/images/keep.jpg';

        Storage::disk('public')->put(
            $imagePath,
            'image-content'
        );

        $achievement = $this->achievement(
            $athlete,
            [
                'image' => $imagePath,
            ]
        );

        $achievementId = $achievement->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.achievements.destroy',
                    $achievement
                )
            );

        $response->assertRedirect(
            route('admin.achievements.index')
        );

        $response->assertSessionHas('success');

        $this->assertSoftDeleted(
            'achievements',
            [
                'id' => $achievementId,
            ]
        );

        Storage::disk('public')->assertExists(
            $imagePath
        );
    }
}
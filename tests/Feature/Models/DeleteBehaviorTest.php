<?php

namespace Tests\Feature\Models;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryMedia;
use App\Models\MembershipRegistration;
use App\Models\OrganizationMember;
use App\Models\OrganizationPeriod;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteBehaviorTest extends TestCase
{
    use RefreshDatabase;

    public function test_soft_deleting_athlete_does_not_delete_achievement(): void
    {
        $athlete = Athlete::create([
            'name' => 'Atlet Prestasi',
            'slug' => 'atlet-prestasi',
            'status' => Athlete::STATUS_ACTIVE,
        ]);

        $achievement = Achievement::create([
            'athlete_id' => $athlete->id,
            'type' => Achievement::TYPE_INDIVIDUAL,
            'title' => 'Juara Nasional',
            'level' => Achievement::LEVEL_NASIONAL,
            'year' => 2026,
        ]);

        $athlete->delete();

        $this->assertSoftDeleted('athletes', [
            'id' => $athlete->id,
        ]);

        $this->assertDatabaseHas('achievements', [
            'id' => $achievement->id,
            'athlete_id' => $athlete->id,
        ]);
    }

    public function test_hard_deleting_athlete_with_achievement_is_restricted(): void
    {
        $athlete = Athlete::create([
            'name' => 'Atlet Terikat Prestasi',
            'slug' => 'atlet-terikat-prestasi',
            'status' => Athlete::STATUS_ACTIVE,
        ]);

        Achievement::create([
            'athlete_id' => $athlete->id,
            'type' => Achievement::TYPE_INDIVIDUAL,
            'title' => 'Juara 1',
            'level' => Achievement::LEVEL_NASIONAL,
            'year' => 2026,
        ]);

        $this->expectException(QueryException::class);

        $athlete->forceDelete();
    }

    public function test_hard_deleting_event_sets_gallery_album_event_id_to_null(): void
    {
        $event = Event::create([
            'title' => 'Event Utama',
            'slug' => 'event-utama',
            'date_start' => now()->addDay(),
            'date_end' => now()->addDays(2),
        ]);

        $album = GalleryAlbum::create([
            'title' => 'Album Event',
            'slug' => 'album-event',
            'event_id' => $event->id,
        ]);

        $event->forceDelete();

        $this->assertDatabaseHas('gallery_albums', [
            'id' => $album->id,
            'event_id' => null,
        ]);
    }

    public function test_hard_deleting_gallery_album_cascades_to_gallery_media(): void
    {
        $album = GalleryAlbum::create([
            'title' => 'Album Galeri',
            'slug' => 'album-galeri',
        ]);

        $media = GalleryMedia::create([
            'album_id' => $album->id,
            'type' => GalleryMedia::TYPE_IMAGE,
            'file_path' => 'gallery/example.jpg',
        ]);

        $album->forceDelete();

        $this->assertDatabaseMissing('gallery_media', [
            'id' => $media->id,
        ]);
    }

    public function test_deleting_user_sets_related_foreign_keys_to_null(): void
    {
        $user = User::factory()->create();

        $event = Event::create([
            'title' => 'Event Admin',
            'slug' => 'event-admin',
            'date_start' => now()->addDay(),
            'date_end' => now()->addDays(2),
            'created_by' => $user->id,
        ]);

        $announcement = Announcement::create([
            'title' => 'Berita Admin',
            'slug' => 'berita-admin',
            'content' => 'Isi berita.',
            'created_by' => $user->id,
        ]);

        $registration = MembershipRegistration::create([
            'full_name' => 'Calon Anggota',
            'nim' => '20269999',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'reviewed_by' => $user->id,
        ]);

        $user->delete();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'created_by' => null,
        ]);

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'created_by' => null,
        ]);

        $this->assertDatabaseHas('membership_registrations', [
            'id' => $registration->id,
            'reviewed_by' => null,
        ]);
    }

    public function test_deleting_organization_period_with_members_is_restricted(): void
    {
        $period = OrganizationPeriod::create([
            'period_name' => '2026/2027',
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'is_active' => true,
        ]);

        OrganizationMember::create([
            'period_id' => $period->id,
            'name' => 'Ketua UKM',
            'position' => 'Ketua',
        ]);

        $this->expectException(QueryException::class);

        $period->delete();
    }
}
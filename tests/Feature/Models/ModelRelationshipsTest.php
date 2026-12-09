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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_relationships_work(): void
    {
        $user = User::factory()->create();

        $event = Event::create([
            'title' => 'Kejuaraan Nasional',
            'slug' => 'kejuaraan-nasional',
            'date_start' => now()->addDay(),
            'date_end' => now()->addDays(2),
            'created_by' => $user->id,
        ]);

        $announcement = Announcement::create([
            'title' => 'Pengumuman Latihan',
            'slug' => 'pengumuman-latihan',
            'content' => 'Latihan tetap dilaksanakan.',
            'created_by' => $user->id,
        ]);

        $registration = MembershipRegistration::create([
            'full_name' => 'Calon Anggota',
            'nim' => '20260001',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'reviewed_by' => $user->id,
        ]);

        $this->assertTrue(
            $user->createdEvents->contains($event)
        );

        $this->assertTrue(
            $user->createdAnnouncements->contains($announcement)
        );

        $this->assertTrue(
            $user->reviewedMembershipRegistrations->contains($registration)
        );
    }

    public function test_athlete_and_achievement_relationships_work(): void
    {
        $athlete = Athlete::create([
            'name' => 'Atlet Prestasi',
            'slug' => 'atlet-prestasi',
            'status' => Athlete::STATUS_ACTIVE,
        ]);

        $achievement = Achievement::create([
            'athlete_id' => $athlete->id,
            'type' => Achievement::TYPE_INDIVIDUAL,
            'title' => 'Juara 1',
            'level' => Achievement::LEVEL_NASIONAL,
            'year' => 2026,
        ]);

        $this->assertTrue(
            $athlete->achievements->contains($achievement)
        );

        $this->assertTrue(
            $achievement->athlete->is($athlete)
        );
    }

    public function test_event_and_gallery_relationships_work(): void
    {
        $event = Event::create([
            'title' => 'Event Galeri',
            'slug' => 'event-galeri',
            'date_start' => now()->addDay(),
            'date_end' => now()->addDays(2),
        ]);

        $album = GalleryAlbum::create([
            'title' => 'Dokumentasi Event',
            'slug' => 'dokumentasi-event',
            'event_id' => $event->id,
        ]);

        $media = GalleryMedia::create([
            'album_id' => $album->id,
            'type' => GalleryMedia::TYPE_IMAGE,
            'file_path' => 'gallery/test.jpg',
            'sort_order' => 1,
        ]);

        $this->assertTrue(
            $event->galleryAlbums->contains($album)
        );

        $this->assertTrue(
            $album->event->is($event)
        );

        $this->assertTrue(
            $album->media->contains($media)
        );

        $this->assertTrue(
            $media->album->is($album)
        );
    }

    public function test_organization_period_and_members_relationships_work(): void
    {
        $period = OrganizationPeriod::create([
            'period_name' => '2026/2027',
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'is_active' => true,
        ]);

        $member = OrganizationMember::create([
            'period_id' => $period->id,
            'name' => 'Ketua UKM',
            'position' => 'Ketua',
            'sort_order' => 1,
        ]);

        $this->assertTrue(
            $period->members->contains($member)
        );

        $this->assertTrue(
            $member->period->is($period)
        );
    }

    public function test_announcement_creator_relationship_works(): void
    {
        $user = User::factory()->create();

        $announcement = Announcement::create([
            'title' => 'Berita UKM',
            'slug' => 'berita-ukm',
            'content' => 'Isi berita UKM.',
            'created_by' => $user->id,
        ]);

        $this->assertTrue(
            $announcement->creator->is($user)
        );
    }

    public function test_membership_registration_reviewer_relationship_works(): void
    {
        $user = User::factory()->create();

        $registration = MembershipRegistration::create([
            'full_name' => 'Mahasiswa Baru',
            'nim' => '20260002',
            'email' => 'mahasiswa@example.com',
            'phone' => '081234567891',
            'reviewed_by' => $user->id,
        ]);

        $this->assertTrue(
            $registration->reviewer->is($user)
        );
    }
}
<?php

namespace Tests\Feature\Models;

use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\ContactMessage;
use App\Models\MembershipRegistration;
use App\Models\OrganizationPeriod;
use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ModelScopesTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_athlete_active_and_alumni_scopes_work(): void
    {
        Athlete::create([
            'name' => 'Atlet Aktif',
            'slug' => 'atlet-aktif',
            'status' => Athlete::STATUS_ACTIVE,
        ]);

        Athlete::create([
            'name' => 'Atlet Alumni',
            'slug' => 'atlet-alumni',
            'status' => Athlete::STATUS_ALUMNI,
        ]);

        Athlete::create([
            'name' => 'Atlet Tidak Aktif',
            'slug' => 'atlet-tidak-aktif',
            'status' => Athlete::STATUS_INACTIVE,
        ]);

        $this->assertSame(
            ['Atlet Aktif'],
            Athlete::active()->pluck('name')->all()
        );

        $this->assertSame(
            ['Atlet Alumni'],
            Athlete::alumni()->pluck('name')->all()
        );
    }

    public function test_schedule_active_and_ordered_scopes_work(): void
    {
        Schedule::create([
            'day_of_week' => 5,
            'time_start' => '18:00:00',
            'time_end' => '22:00:00',
            'location' => 'Lapangan Jumat',
            'is_active' => true,
        ]);

        Schedule::create([
            'day_of_week' => 1,
            'time_start' => '18:00:00',
            'time_end' => '22:00:00',
            'location' => 'Lapangan Senin',
            'is_active' => true,
        ]);

        Schedule::create([
            'day_of_week' => 3,
            'time_start' => '18:00:00',
            'time_end' => '22:00:00',
            'location' => 'Jadwal Nonaktif',
            'is_active' => false,
        ]);

        $this->assertCount(
            2,
            Schedule::active()->get()
        );

        $orderedDays = Schedule::active()
            ->ordered()
            ->get()
            ->map(fn (Schedule $schedule) => $schedule->day_of_week)
            ->all();

        $this->assertSame(
            [1, 5],
            $orderedDays
        );
    }

    public function test_organization_period_active_scope_works(): void
    {
        OrganizationPeriod::create([
            'period_name' => '2026/2027',
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'is_active' => true,
        ]);

        OrganizationPeriod::create([
            'period_name' => '2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2026-01-01',
            'is_active' => false,
        ]);

        $this->assertSame(
            ['2026/2027'],
            OrganizationPeriod::active()
                ->pluck('period_name')
                ->all()
        );
    }

    public function test_announcement_published_scope_only_returns_currently_published_items(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        Announcement::create([
            'title' => 'Berita Aktif',
            'slug' => 'berita-aktif',
            'content' => 'Isi berita.',
            'is_published' => true,
            'published_at' => now()->subHour(),
        ]);

        Announcement::create([
            'title' => 'Berita Masa Depan',
            'slug' => 'berita-masa-depan',
            'content' => 'Isi berita.',
            'is_published' => true,
            'published_at' => now()->addHour(),
        ]);

        Announcement::create([
            'title' => 'Draft',
            'slug' => 'draft',
            'content' => 'Isi berita.',
            'is_published' => false,
            'published_at' => now()->subHour(),
        ]);

        Announcement::create([
            'title' => 'Tanpa Tanggal Publikasi',
            'slug' => 'tanpa-tanggal-publikasi',
            'content' => 'Isi berita.',
            'is_published' => true,
            'published_at' => null,
        ]);

        $this->assertSame(
            ['Berita Aktif'],
            Announcement::published()
                ->pluck('title')
                ->all()
        );
    }

    public function test_membership_registration_status_scopes_work(): void
    {
        $base = [
            'email' => 'anggota@example.com',
            'phone' => '08123456789',
        ];

        MembershipRegistration::create([
            ...$base,
            'full_name' => 'Pending',
            'nim' => '001',
            'status' => MembershipRegistration::STATUS_PENDING,
        ]);

        MembershipRegistration::create([
            ...$base,
            'full_name' => 'Approved',
            'nim' => '002',
            'status' => MembershipRegistration::STATUS_APPROVED,
        ]);

        MembershipRegistration::create([
            ...$base,
            'full_name' => 'Rejected',
            'nim' => '003',
            'status' => MembershipRegistration::STATUS_REJECTED,
        ]);

        $this->assertSame(
            ['Pending'],
            MembershipRegistration::pending()
                ->pluck('full_name')
                ->all()
        );

        $this->assertSame(
            ['Approved'],
            MembershipRegistration::approved()
                ->pluck('full_name')
                ->all()
        );

        $this->assertSame(
            ['Rejected'],
            MembershipRegistration::rejected()
                ->pluck('full_name')
                ->all()
        );
    }

    public function test_contact_message_read_and_unread_scopes_work(): void
    {
        ContactMessage::create([
            'name' => 'Pesan Belum Dibaca',
            'email' => 'unread@example.com',
            'message' => 'Pesan.',
            'is_read' => false,
        ]);

        ContactMessage::create([
            'name' => 'Pesan Sudah Dibaca',
            'email' => 'read@example.com',
            'message' => 'Pesan.',
            'is_read' => true,
        ]);

        $this->assertSame(
            ['Pesan Belum Dibaca'],
            ContactMessage::unread()
                ->pluck('name')
                ->all()
        );

        $this->assertSame(
            ['Pesan Sudah Dibaca'],
            ContactMessage::read()
                ->pluck('name')
                ->all()
        );
    }
}
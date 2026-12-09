<?php

namespace Tests\Feature\Models;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\ContactMessage;
use App\Models\GalleryMedia;
use App\Models\MembershipRegistration;
use App\Models\OrganizationPeriod;
use App\Models\Schedule;
use Tests\TestCase;

class ModelHelpersAndCastsTest extends TestCase
{
    public function test_achievement_type_helpers_work(): void
    {
        $individual = new Achievement([
            'type' => Achievement::TYPE_INDIVIDUAL,
        ]);

        $team = new Achievement([
            'type' => Achievement::TYPE_TEAM,
        ]);

        $this->assertTrue($individual->isIndividual());
        $this->assertFalse($individual->isTeam());

        $this->assertTrue($team->isTeam());
        $this->assertFalse($team->isIndividual());
    }

    public function test_membership_registration_status_helpers_work(): void
    {
        $pending = new MembershipRegistration([
            'status' => MembershipRegistration::STATUS_PENDING,
        ]);

        $approved = new MembershipRegistration([
            'status' => MembershipRegistration::STATUS_APPROVED,
        ]);

        $rejected = new MembershipRegistration([
            'status' => MembershipRegistration::STATUS_REJECTED,
        ]);

        $this->assertTrue($pending->isPending());
        $this->assertFalse($pending->isApproved());
        $this->assertFalse($pending->isRejected());

        $this->assertTrue($approved->isApproved());
        $this->assertFalse($approved->isPending());

        $this->assertTrue($rejected->isRejected());
        $this->assertFalse($rejected->isApproved());
    }

    public function test_contact_message_is_unread_helper_works(): void
    {
        $unread = new ContactMessage([
            'is_read' => false,
        ]);

        $read = new ContactMessage([
            'is_read' => true,
        ]);

        $this->assertTrue($unread->isUnread());
        $this->assertFalse($read->isUnread());
    }

    public function test_athlete_join_date_is_cast_to_date(): void
    {
        $athlete = new Athlete([
            'join_date' => '2026-09-09',
        ]);

        $this->assertSame(
            '2026-09-09',
            $athlete->join_date->format('Y-m-d')
        );
    }

    public function test_boolean_casts_work(): void
    {
        $schedule = new Schedule([
            'is_active' => 1,
        ]);

        $period = new OrganizationPeriod([
            'is_active' => 0,
        ]);

        $announcement = new Announcement([
            'is_published' => 1,
        ]);

        $this->assertTrue($schedule->is_active);
        $this->assertFalse($period->is_active);
        $this->assertTrue($announcement->is_published);
    }

    public function test_integer_casts_work(): void
    {
        $schedule = new Schedule([
            'day_of_week' => '5',
        ]);

        $media = new GalleryMedia([
            'sort_order' => '7',
        ]);

        $achievement = new Achievement([
            'year' => '2026',
        ]);

        $this->assertSame(5, $schedule->day_of_week);
        $this->assertSame(7, $media->sort_order);
        $this->assertSame(2026, $achievement->year);
    }

    public function test_organization_period_dates_are_cast_to_dates(): void
    {
        $period = new OrganizationPeriod([
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
        ]);

        $this->assertSame(
            '2026-01-01',
            $period->start_date->format('Y-m-d')
        );

        $this->assertSame(
            '2027-01-01',
            $period->end_date->format('Y-m-d')
        );
    }
}
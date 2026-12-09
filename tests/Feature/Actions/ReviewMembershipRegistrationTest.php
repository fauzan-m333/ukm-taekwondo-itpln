<?php

namespace Tests\Feature\Actions;

use App\Actions\Membership\ReviewMembershipRegistration;
use App\Models\MembershipRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ReviewMembershipRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function reviewer(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function pendingRegistration(): MembershipRegistration
    {
        return MembershipRegistration::create([
            'full_name' => 'Calon Anggota',
            'nim' => '20260001',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'status' => MembershipRegistration::STATUS_PENDING,
        ]);
    }

    public function test_pending_registration_can_be_approved(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-14 10:00:00', 'Asia/Jakarta')
        );

        $reviewer = $this->reviewer();
        $registration = $this->pendingRegistration();

        $result = app(ReviewMembershipRegistration::class)
            ->execute(
                $registration,
                $reviewer,
                MembershipRegistration::STATUS_APPROVED,
                'Data telah diverifikasi.'
            );

        $this->assertSame(
            MembershipRegistration::STATUS_APPROVED,
            $result->status
        );

        $this->assertSame(
            'Data telah diverifikasi.',
            $result->admin_note
        );

        $this->assertSame(
            $reviewer->id,
            $result->reviewed_by
        );

        $this->assertTrue(
            $result->reviewed_at->equalTo(now())
        );
    }

    public function test_pending_registration_can_be_rejected(): void
    {
        $reviewer = $this->reviewer();
        $registration = $this->pendingRegistration();

        $result = app(ReviewMembershipRegistration::class)
            ->execute(
                $registration,
                $reviewer,
                MembershipRegistration::STATUS_REJECTED,
                'Data belum memenuhi ketentuan.'
            );

        $this->assertSame(
            MembershipRegistration::STATUS_REJECTED,
            $result->status
        );

        $this->assertSame(
            $reviewer->id,
            $result->reviewed_by
        );

        $this->assertNotNull(
            $result->reviewed_at
        );
    }

    public function test_approved_registration_cannot_be_reviewed_again(): void
    {
        $reviewer = $this->reviewer();

        $registration = MembershipRegistration::create([
            'full_name' => 'Anggota',
            'nim' => '20260002',
            'email' => 'anggota@example.com',
            'phone' => '081111111111',
            'status' => MembershipRegistration::STATUS_APPROVED,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        $this->expectException(ValidationException::class);

        app(ReviewMembershipRegistration::class)
            ->execute(
                $registration,
                $reviewer,
                MembershipRegistration::STATUS_REJECTED
            );
    }

    public function test_rejected_registration_cannot_be_reviewed_again(): void
    {
        $reviewer = $this->reviewer();

        $registration = MembershipRegistration::create([
            'full_name' => 'Calon Anggota Ditolak',
            'nim' => '20260003',
            'email' => 'ditolak@example.com',
            'phone' => '082222222222',
            'status' => MembershipRegistration::STATUS_REJECTED,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        $this->expectException(ValidationException::class);

        app(ReviewMembershipRegistration::class)
            ->execute(
                $registration,
                $reviewer,
                MembershipRegistration::STATUS_APPROVED
            );
    }

    public function test_pending_status_cannot_be_used_as_review_decision(): void
    {
        $reviewer = $this->reviewer();
        $registration = $this->pendingRegistration();

        $this->expectException(ValidationException::class);

        app(ReviewMembershipRegistration::class)
            ->execute(
                $registration,
                $reviewer,
                MembershipRegistration::STATUS_PENDING
            );
    }

    public function test_review_metadata_is_set_by_the_action(): void
    {
        $reviewer = $this->reviewer();
        $registration = $this->pendingRegistration();

        $result = app(ReviewMembershipRegistration::class)
            ->execute(
                $registration,
                $reviewer,
                MembershipRegistration::STATUS_APPROVED
            );

        $this->assertSame(
            $reviewer->id,
            $result->reviewed_by
        );

        $this->assertNotNull(
            $result->reviewed_at
        );

        $this->assertTrue(
            $result->reviewer->is($reviewer)
        );
    }
}
<?php

namespace Tests\Feature\Http;

use App\Models\MembershipRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMembershipRegistrationHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function pendingRegistration(
        array $overrides = []
    ): MembershipRegistration {
        return MembershipRegistration::create(
            array_merge([
                'full_name' => 'Calon Anggota',
                'nim' => '20260001',
                'email' => 'calon@example.com',
                'phone' => '081234567890',
                'faculty_program' => 'Teknik Informatika',
                'status' => MembershipRegistration::STATUS_PENDING,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_registration_admin_page(): void
    {
        $response = $this->get(
            route('admin.membership-registrations.index')
        );

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_registration_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.membership-registrations.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_registration_list(): void
    {
        $admin = $this->admin();

        $registration = $this->pendingRegistration();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.membership-registrations.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.membership-registrations.index'
        );

        $response->assertSee(
            $registration->full_name
        );

        $response->assertSee(
            $registration->nim
        );
    }

    public function test_active_admin_can_view_registration_detail(): void
    {
        $admin = $this->admin();

        $registration = $this->pendingRegistration();

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.membership-registrations.show',
                    $registration
                )
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.membership-registrations.show'
        );

        $response->assertSee(
            $registration->full_name
        );

        $response->assertSee(
            $registration->email
        );
    }

    public function test_admin_can_approve_pending_registration(): void
    {
        $admin = $this->admin();

        $registration = $this->pendingRegistration();

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.membership-registrations.review',
                    $registration
                ),
                [
                    'decision' => MembershipRegistration::STATUS_APPROVED,
                    'admin_note' => 'Data sudah diverifikasi.',
                ]
            );

        $response->assertRedirect(
            route(
                'admin.membership-registrations.show',
                $registration
            )
        );

        $response->assertSessionHas('success');

        $registration->refresh();

        $this->assertSame(
            MembershipRegistration::STATUS_APPROVED,
            $registration->status
        );

        $this->assertSame(
            $admin->id,
            $registration->reviewed_by
        );

        $this->assertNotNull(
            $registration->reviewed_at
        );

        $this->assertSame(
            'Data sudah diverifikasi.',
            $registration->admin_note
        );
    }

    public function test_admin_can_reject_pending_registration(): void
    {
        $admin = $this->admin();

        $registration = $this->pendingRegistration();

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.membership-registrations.review',
                    $registration
                ),
                [
                    'decision' => MembershipRegistration::STATUS_REJECTED,
                    'admin_note' => 'Data belum memenuhi ketentuan.',
                ]
            );

        $response->assertRedirect(
            route(
                'admin.membership-registrations.show',
                $registration
            )
        );

        $registration->refresh();

        $this->assertSame(
            MembershipRegistration::STATUS_REJECTED,
            $registration->status
        );

        $this->assertSame(
            $admin->id,
            $registration->reviewed_by
        );

        $this->assertNotNull(
            $registration->reviewed_at
        );
    }

    public function test_processed_registration_cannot_be_reviewed_again(): void
    {
        $admin = $this->admin();

        $registration = $this->pendingRegistration([
            'status' => MembershipRegistration::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'admin.membership-registrations.show',
                    $registration
                )
            )
            ->patch(
                route(
                    'admin.membership-registrations.review',
                    $registration
                ),
                [
                    'decision' => MembershipRegistration::STATUS_REJECTED,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.membership-registrations.show',
                $registration
            )
        );

        $response->assertSessionHasErrors('status');

        $this->assertSame(
            MembershipRegistration::STATUS_APPROVED,
            $registration->fresh()->status
        );
    }

    public function test_invalid_review_decision_is_rejected(): void
    {
        $admin = $this->admin();

        $registration = $this->pendingRegistration();

        $response = $this
            ->actingAs($admin)
            ->from(
                route(
                    'admin.membership-registrations.show',
                    $registration
                )
            )
            ->patch(
                route(
                    'admin.membership-registrations.review',
                    $registration
                ),
                [
                    'decision' => 'pending',
                ]
            );

        $response->assertRedirect(
            route(
                'admin.membership-registrations.show',
                $registration
            )
        );

        $response->assertSessionHasErrors('decision');

        $this->assertSame(
            MembershipRegistration::STATUS_PENDING,
            $registration->fresh()->status
        );
    }
}
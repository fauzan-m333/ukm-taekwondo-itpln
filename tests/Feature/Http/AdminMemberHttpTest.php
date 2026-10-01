<?php

namespace Tests\Feature\Http;

use App\Models\Member;
use App\Models\MembershipRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMemberHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function approvedRegistration(
        array $overrides = []
    ): MembershipRegistration {
        return MembershipRegistration::create(
            array_merge([
                'full_name' => 'Malik Abdul',
                'nim' => '202431155',
                'email' => 'malik@example.com',
                'phone' => '085362091556',
                'faculty_program' => 'Teknik Informatika',
                'status' => MembershipRegistration::STATUS_APPROVED,
                'reviewed_at' => now(),
            ], $overrides)
        );
    }

    private function member(
        array $overrides = []
    ): Member {
        return Member::create(
            array_merge([
                'full_name' => 'Fauzan Muhammad',
                'nim' => '202431100',
                'email' => 'fauzan@example.com',
                'phone' => '081234567890',
                'faculty_program' => 'Teknik Informatika',
                'join_date' => '2026-10-01',
                'status' => Member::STATUS_ACTIVE,
                'notes' => 'Anggota aktif.',
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_member_admin_page(): void
    {
        $response = $this->get(
            route('admin.members.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_member_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.members.index')
            );

        $response->assertForbidden();
    }

    public function test_admin_can_view_member_list(): void
    {
        $admin = $this->admin();

        $member = $this->member();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.members.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.members.index'
        );

        $response->assertSee(
            $member->full_name
        );

        $response->assertSee(
            $member->nim
        );
    }

    public function test_admin_can_create_member_manually(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.members.store'),
                [
                    'full_name' => 'Ahmad Fadli',
                    'nim' => '202431200',
                    'email' => 'ahmad@example.com',
                    'phone' => '081298765432',
                    'faculty_program' => 'Teknik Elektro',
                    'join_date' => '2026-10-02',
                    'status' => Member::STATUS_ACTIVE,
                    'notes' => 'Anggota baru.',
                ]
            );

        $response->assertRedirect(
            route('admin.members.create')
        );

        $response->assertSessionHas(
            'success'
        );

        $this->assertDatabaseHas(
            'members',
            [
                'full_name' => 'Ahmad Fadli',
                'nim' => '202431200',
                'email' => 'ahmad@example.com',
                'status' => Member::STATUS_ACTIVE,
            ]
        );
    }

    public function test_admin_can_update_member(): void
    {
        $admin = $this->admin();

        $member = $this->member();

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.members.update',
                    $member
                ),
                [
                    'full_name' => 'Fauzan M',
                    'nim' => $member->nim,
                    'email' => $member->email,
                    'phone' => '081111111111',
                    'faculty_program' => 'Teknik Informatika',
                    'join_date' => '2026-10-01',
                    'status' => Member::STATUS_ALUMNI,
                    'notes' => 'Data diperbarui.',
                ]
            );

        $response->assertRedirect(
            route('admin.members.index')
        );

        $response->assertSessionHas(
            'success'
        );

        $this->assertDatabaseHas(
            'members',
            [
                'id' => $member->id,
                'full_name' => 'Fauzan M',
                'phone' => '081111111111',
                'status' => Member::STATUS_ALUMNI,
                'notes' => 'Data diperbarui.',
            ]
        );
    }

    public function test_admin_can_permanently_delete_dummy_member(): void
    {
        $admin = $this->admin();

        $member = $this->member([
            'full_name' => 'Data Dummy',
            'nim' => 'DUMMY001',
            'email' => 'dummy@example.com',
        ]);

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.members.destroy',
                    $member
                )
            );

        $response->assertRedirect(
            route('admin.members.index')
        );

        $response->assertSessionHas(
            'success'
        );

        $this->assertDatabaseMissing(
            'members',
            [
                'id' => $member->id,
            ]
        );
    }

    public function test_approved_registration_can_open_member_conversion_form(): void
    {
        $admin = $this->admin();

        $registration = $this
            ->approvedRegistration();

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.members.create-from-registration',
                    $registration
                )
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.members.create'
        );

        $response->assertViewHas(
            'registration'
        );

        $response->assertSee(
            $registration->full_name
        );

        $response->assertSee(
            $registration->nim
        );

        $response->assertSee(
            $registration->email
        );
    }

    public function test_approved_registration_can_be_converted_to_member(): void
    {
        $admin = $this->admin();

        $registration = $this
            ->approvedRegistration();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.members.store'),
                [
                    'membership_registration_id' =>
                        $registration->id,

                    /*
                     * Nilai identitas sengaja dibuat berbeda.
                     * Controller harus mengambil ulang identitas
                     * asli dari data pendaftaran.
                     */
                    'full_name' => 'Nama Manipulasi',
                    'nim' => '999999999',
                    'email' => 'manipulasi@example.com',
                    'phone' => '080000000000',
                    'faculty_program' => 'Program Salah',

                    'join_date' => '2026-10-02',
                    'status' => Member::STATUS_ACTIVE,
                    'notes' => 'Dikonversi dari pendaftaran.',
                ]
            );

        $response->assertRedirect(
            route('admin.members.index')
        );

        $response->assertSessionHas(
            'success'
        );

        $this->assertDatabaseHas(
            'members',
            [
                'membership_registration_id' =>
                    $registration->id,

                'full_name' =>
                    $registration->full_name,

                'nim' =>
                    $registration->nim,

                'email' =>
                    $registration->email,

                'phone' =>
                    $registration->phone,

                'faculty_program' =>
                    $registration->faculty_program,

                'status' =>
                    Member::STATUS_ACTIVE,
            ]
        );

        $this->assertDatabaseMissing(
            'members',
            [
                'membership_registration_id' =>
                    $registration->id,

                'full_name' =>
                    'Nama Manipulasi',
            ]
        );
    }

    public function test_pending_registration_cannot_be_converted_to_member(): void
    {
        $admin = $this->admin();

        $registration = $this
            ->approvedRegistration([
                'status' =>
                    MembershipRegistration::STATUS_PENDING,

                'reviewed_at' => null,
            ]);

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.members.create-from-registration',
                    $registration
                )
            );

        $response->assertRedirect(
            route(
                'admin.membership-registrations.show',
                $registration
            )
        );

        $response->assertSessionHasErrors();

        $this->assertDatabaseMissing(
            'members',
            [
                'membership_registration_id' =>
                    $registration->id,
            ]
        );
    }

    public function test_rejected_registration_cannot_be_converted_to_member(): void
    {
        $admin = $this->admin();

        $registration = $this
            ->approvedRegistration([
                'status' =>
                    MembershipRegistration::STATUS_REJECTED,
            ]);

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.members.create-from-registration',
                    $registration
                )
            );

        $response->assertRedirect(
            route(
                'admin.membership-registrations.show',
                $registration
            )
        );

        $response->assertSessionHasErrors();

        $this->assertDatabaseMissing(
            'members',
            [
                'membership_registration_id' =>
                    $registration->id,
            ]
        );
    }

    public function test_same_registration_cannot_create_two_members(): void
    {
        $admin = $this->admin();

        $registration = $this
            ->approvedRegistration();

        Member::create([
            'membership_registration_id' =>
                $registration->id,

            'full_name' =>
                $registration->full_name,

            'nim' =>
                $registration->nim,

            'email' =>
                $registration->email,

            'phone' =>
                $registration->phone,

            'faculty_program' =>
                $registration->faculty_program,

            'join_date' => '2026-10-02',

            'status' =>
                Member::STATUS_ACTIVE,
        ]);

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.members.create-from-registration',
                    $registration
                )
            );

        $member = Member::query()
            ->where(
                'membership_registration_id',
                $registration->id
            )
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.members.edit',
                $member
            )
        );

        $this->assertSame(
            1,
            Member::query()
                ->where(
                    'membership_registration_id',
                    $registration->id
                )
                ->count()
        );
    }
}
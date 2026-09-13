<?php

namespace Tests\Feature\Http;

use App\Models\MembershipRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipRegistrationHttpTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Mahasiswa ITPLN',
            'nim' => '20260001',
            'email' => 'mahasiswa@example.com',
            'phone' => '081234567890',
            'faculty_program' => 'Teknik Informatika',
            'message' => 'Saya ingin bergabung.',
        ], $overrides);
    }

    public function test_registration_form_can_be_opened(): void
    {
        $response = $this->get('/pendaftaran');

        $response->assertOk();
        $response->assertViewIs('membership.create');
    }

    public function test_valid_registration_creates_pending_record(): void
    {
        $response = $this
            ->from('/pendaftaran')
            ->post('/pendaftaran', $this->validPayload());

        $response->assertRedirect(
            route('membership.create')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('membership_registrations', [
            'full_name' => 'Mahasiswa ITPLN',
            'nim' => '20260001',
            'email' => 'mahasiswa@example.com',
            'status' => MembershipRegistration::STATUS_PENDING,
        ]);
    }

    public function test_invalid_registration_is_rejected_by_validation(): void
    {
        $response = $this
            ->from('/pendaftaran')
            ->post('/pendaftaran', [
                'full_name' => '',
                'nim' => '',
                'email' => 'bukan-email',
                'phone' => '',
            ]);

        $response->assertRedirect('/pendaftaran');

        $response->assertSessionHasErrors([
            'full_name',
            'nim',
            'email',
            'phone',
        ]);

        $this->assertSame(
            0,
            MembershipRegistration::count()
        );
    }

    public function test_pending_nim_cannot_register_again(): void
    {
        MembershipRegistration::create([
            'full_name' => 'Pendaftar Pertama',
            'nim' => '20260001',
            'email' => 'pertama@example.com',
            'phone' => '081111111111',
            'status' => MembershipRegistration::STATUS_PENDING,
        ]);

        $response = $this
            ->from('/pendaftaran')
            ->post(
                '/pendaftaran',
                $this->validPayload([
                    'email' => 'kedua@example.com',
                ])
            );

        $response->assertRedirect('/pendaftaran');
        $response->assertSessionHasErrors('nim');

        $this->assertSame(
            1,
            MembershipRegistration::where(
                'nim',
                '20260001'
            )->count()
        );
    }

    public function test_approved_nim_cannot_register_again(): void
    {
        MembershipRegistration::create([
            'full_name' => 'Anggota Lama',
            'nim' => '20260001',
            'email' => 'lama@example.com',
            'phone' => '081111111111',
            'status' => MembershipRegistration::STATUS_APPROVED,
        ]);

        $response = $this
            ->from('/pendaftaran')
            ->post(
                '/pendaftaran',
                $this->validPayload()
            );

        $response->assertRedirect('/pendaftaran');
        $response->assertSessionHasErrors('nim');

        $this->assertSame(
            1,
            MembershipRegistration::where(
                'nim',
                '20260001'
            )->count()
        );
    }

    public function test_rejected_nim_can_register_again(): void
    {
        MembershipRegistration::create([
            'full_name' => 'Pendaftar Lama',
            'nim' => '20260001',
            'email' => 'lama@example.com',
            'phone' => '081111111111',
            'status' => MembershipRegistration::STATUS_REJECTED,
        ]);

        $response = $this
            ->from('/pendaftaran')
            ->post(
                '/pendaftaran',
                $this->validPayload([
                    'email' => 'baru@example.com',
                ])
            );

        $response->assertRedirect(
            route('membership.create')
        );

        $this->assertSame(
            2,
            MembershipRegistration::where(
                'nim',
                '20260001'
            )->count()
        );

        $latest = MembershipRegistration::query()
            ->where('nim', '20260001')
            ->latest('id')
            ->firstOrFail();

        $this->assertSame(
            MembershipRegistration::STATUS_PENDING,
            $latest->status
        );
    }

    public function test_public_request_cannot_set_internal_review_fields(): void
    {
        $this->post(
            '/pendaftaran',
            $this->validPayload([
                'status' => MembershipRegistration::STATUS_APPROVED,
                'admin_note' => 'HACKED',
                'reviewed_by' => 999,
                'reviewed_at' => now(),
            ])
        );

        $registration = MembershipRegistration::firstOrFail();

        $this->assertSame(
            MembershipRegistration::STATUS_PENDING,
            $registration->status
        );

        $this->assertNull($registration->admin_note);
        $this->assertNull($registration->reviewed_by);
        $this->assertNull($registration->reviewed_at);
    }
}
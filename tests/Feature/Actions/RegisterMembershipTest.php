<?php

namespace Tests\Feature\Actions;

use App\Actions\Membership\RegisterMembership;
use App\Models\MembershipRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RegisterMembershipTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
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

    public function test_first_registration_is_allowed_and_created_as_pending(): void
    {
        $registration = app(RegisterMembership::class)
            ->execute($this->validData());

        $this->assertSame(
            MembershipRegistration::STATUS_PENDING,
            $registration->status
        );

        $this->assertDatabaseHas('membership_registrations', [
            'nim' => '20260001',
            'status' => MembershipRegistration::STATUS_PENDING,
        ]);
    }

    public function test_pending_registration_blocks_new_registration_for_same_nim(): void
    {
        app(RegisterMembership::class)
            ->execute($this->validData());

        $this->expectException(ValidationException::class);

        app(RegisterMembership::class)
            ->execute($this->validData([
                'email' => 'kedua@example.com',
            ]));
    }

    public function test_approved_registration_blocks_new_registration_for_same_nim(): void
    {
        MembershipRegistration::create([
            'full_name' => 'Mahasiswa Lama',
            'nim' => '20260001',
            'email' => 'lama@example.com',
            'phone' => '081111111111',
            'status' => MembershipRegistration::STATUS_APPROVED,
        ]);

        $this->expectException(ValidationException::class);

        app(RegisterMembership::class)
            ->execute($this->validData());
    }

    public function test_rejected_registration_allows_new_registration(): void
    {
        MembershipRegistration::create([
            'full_name' => 'Mahasiswa Lama',
            'nim' => '20260001',
            'email' => 'lama@example.com',
            'phone' => '081111111111',
            'status' => MembershipRegistration::STATUS_REJECTED,
        ]);

        $registration = app(RegisterMembership::class)
            ->execute($this->validData([
                'email' => 'baru@example.com',
            ]));

        $this->assertSame(
            MembershipRegistration::STATUS_PENDING,
            $registration->status
        );

        $this->assertSame(
            2,
            MembershipRegistration::where('nim', '20260001')->count()
        );
    }

    public function test_public_input_cannot_set_review_fields_or_status(): void
    {
        $registration = app(RegisterMembership::class)
            ->execute($this->validData([
                'status' => MembershipRegistration::STATUS_APPROVED,
                'admin_note' => 'Tidak boleh masuk.',
                'reviewed_by' => 999,
                'reviewed_at' => now(),
            ]));

        $this->assertSame(
            MembershipRegistration::STATUS_PENDING,
            $registration->status
        );

        $this->assertNull($registration->admin_note);
        $this->assertNull($registration->reviewed_by);
        $this->assertNull($registration->reviewed_at);
    }

    public function test_different_nim_can_register_normally(): void
    {
        app(RegisterMembership::class)
            ->execute($this->validData());

        app(RegisterMembership::class)
            ->execute($this->validData([
                'nim' => '20260002',
                'email' => 'kedua@example.com',
            ]));

        $this->assertSame(
            2,
            MembershipRegistration::count()
        );
    }
}
<?php

namespace App\Actions\Membership;

use App\Models\MembershipRegistration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegisterMembership
{
    public function execute(array $data): MembershipRegistration
    {
        $nim = $this->normalizeNim($data['nim']);

        $lock = Cache::lock(
            'membership-registration:'.$nim,
            10
        );

        return $lock->block(5, function () use ($data, $nim) {
            return DB::transaction(function () use ($data, $nim) {
                $latestRegistration = MembershipRegistration::query()
                    ->where('nim', $nim)
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                if ($latestRegistration !== null) {
                    if ($latestRegistration->isPending()) {
                        throw ValidationException::withMessages([
                            'nim' => 'Pendaftaran dengan NIM ini masih menunggu proses.',
                        ]);
                    }

                    if ($latestRegistration->isApproved()) {
                        throw ValidationException::withMessages([
                            'nim' => 'NIM ini sudah terdaftar sebagai anggota.',
                        ]);
                    }
                }

                return MembershipRegistration::create([
                    'full_name' => $data['full_name'],
                    'nim' => $nim,
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'faculty_program' => $data['faculty_program'] ?? null,
                    'message' => $data['message'] ?? null,
                    'status' => MembershipRegistration::STATUS_PENDING,
                ]);
            });
        });
    }

    private function normalizeNim(string $nim): string
    {
        return strtolower(trim($nim));
    }
}
<?php

namespace App\Actions\Membership;

use App\Models\MembershipRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewMembershipRegistration
{
    public function execute(
        MembershipRegistration $registration,
        User $reviewer,
        string $decision,
        ?string $adminNote = null
    ): MembershipRegistration {
        if (
            ! in_array(
                $decision,
                [
                    MembershipRegistration::STATUS_APPROVED,
                    MembershipRegistration::STATUS_REJECTED,
                ],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'status' => 'Keputusan review harus approved atau rejected.',
            ]);
        }

        return DB::transaction(function () use (
            $registration,
            $reviewer,
            $decision,
            $adminNote
        ) {
            $lockedRegistration = MembershipRegistration::query()
                ->whereKey($registration->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedRegistration->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Pendaftaran ini sudah pernah diproses.',
                ]);
            }

            $lockedRegistration->update([
                'status' => $decision,
                'admin_note' => $adminNote,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            return $lockedRegistration->fresh();
        });
    }
}

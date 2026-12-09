<?php

namespace App\Actions\Organization;

use App\Models\OrganizationPeriod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ActivateOrganizationPeriod
{
    public function execute(
        OrganizationPeriod $period
    ): OrganizationPeriod {
        $lock = Cache::lock(
            'organization-active-period',
            10
        );

        return $lock->block(5, function () use ($period) {
            return DB::transaction(function () use ($period) {
                $lockedPeriod = OrganizationPeriod::query()
                    ->whereKey($period->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                OrganizationPeriod::query()
                    ->where('is_active', true)
                    ->whereKeyNot($lockedPeriod->getKey())
                    ->update([
                        'is_active' => false,
                    ]);

                if (! $lockedPeriod->is_active) {
                    $lockedPeriod->update([
                        'is_active' => true,
                    ]);
                }

                return $lockedPeriod->fresh();
            });
        });
    }
}
<?php

namespace Tests\Feature\Actions;

use App\Actions\Organization\ActivateOrganizationPeriod;
use App\Models\OrganizationPeriod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivateOrganizationPeriodTest extends TestCase
{
    use RefreshDatabase;

    private function createPeriod(
        string $name,
        bool $active = false
    ): OrganizationPeriod {
        return OrganizationPeriod::create([
            'period_name' => $name,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'is_active' => $active,
        ]);
    }

    public function test_period_can_be_activated(): void
    {
        $period = $this->createPeriod(
            '2026/2027'
        );

        $result = app(ActivateOrganizationPeriod::class)
            ->execute($period);

        $this->assertTrue(
            $result->is_active
        );

        $this->assertSame(
            1,
            OrganizationPeriod::active()->count()
        );
    }

    public function test_activating_new_period_deactivates_previous_period(): void
    {
        $oldPeriod = $this->createPeriod(
            '2025/2026',
            true
        );

        $newPeriod = $this->createPeriod(
            '2026/2027'
        );

        $result = app(ActivateOrganizationPeriod::class)
            ->execute($newPeriod);

        $this->assertTrue(
            $result->is_active
        );

        $this->assertFalse(
            $oldPeriod->fresh()->is_active
        );

        $this->assertSame(
            1,
            OrganizationPeriod::active()->count()
        );
    }

    public function test_activating_same_period_again_is_idempotent(): void
    {
        $period = $this->createPeriod(
            '2026/2027',
            true
        );

        app(ActivateOrganizationPeriod::class)
            ->execute($period);

        app(ActivateOrganizationPeriod::class)
            ->execute($period);

        $this->assertTrue(
            $period->fresh()->is_active
        );

        $this->assertSame(
            1,
            OrganizationPeriod::active()->count()
        );
    }

    public function test_activation_repairs_multiple_active_periods(): void
    {
        $first = $this->createPeriod(
            '2024/2025',
            true
        );

        $second = $this->createPeriod(
            '2025/2026',
            true
        );

        $target = $this->createPeriod(
            '2026/2027'
        );

        app(ActivateOrganizationPeriod::class)
            ->execute($target);

        $this->assertFalse(
            $first->fresh()->is_active
        );

        $this->assertFalse(
            $second->fresh()->is_active
        );

        $this->assertTrue(
            $target->fresh()->is_active
        );

        $this->assertSame(
            1,
            OrganizationPeriod::active()->count()
        );
    }

    public function test_other_period_data_is_not_modified(): void
    {
        $oldPeriod = OrganizationPeriod::create([
            'period_name' => '2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2026-01-01',
            'is_active' => true,
        ]);

        $newPeriod = OrganizationPeriod::create([
            'period_name' => '2026/2027',
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'is_active' => false,
        ]);

        app(ActivateOrganizationPeriod::class)
            ->execute($newPeriod);

        $oldPeriod->refresh();

        $this->assertSame(
            '2025/2026',
            $oldPeriod->period_name
        );

        $this->assertSame(
            '2025-01-01',
            $oldPeriod->start_date->format('Y-m-d')
        );

        $this->assertSame(
            '2026-01-01',
            $oldPeriod->end_date->format('Y-m-d')
        );

        $this->assertFalse(
            $oldPeriod->is_active
        );
    }
}
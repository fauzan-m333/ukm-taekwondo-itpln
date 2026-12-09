<?php

namespace Tests\Feature\Http;

use App\Models\OrganizationPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrganizationPeriodHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function period(
        array $overrides = []
    ): OrganizationPeriod {
        return OrganizationPeriod::create(
            array_merge([
                'period_name' => '2025/2026',
                'start_date' => '2025-01-01',
                'end_date' => '2026-01-01',
                'is_active' => false,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_organization_period_admin_page(): void
    {
        $response = $this->get(
            route('admin.organization-periods.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_organization_period_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.organization-periods.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_organization_period_list(): void
    {
        $admin = $this->admin();

        $period = $this->period();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.organization-periods.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.organization-periods.index'
        );

        $response->assertSee(
            $period->period_name
        );
    }

    public function test_admin_can_create_inactive_organization_period(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.organization-periods.store'),
                [
                    'period_name' => '2026/2027',
                    'start_date' => '2026-01-01',
                    'end_date' => '2027-01-01',

                    // Mencoba menyuntik status aktif.
                    'is_active' => true,
                ]
            );

        $period = OrganizationPeriod::query()
            ->where('period_name', '2026/2027')
            ->firstOrFail();

        $response->assertRedirect(
            route(
                'admin.organization-periods.edit',
                $period
            )
        );

        $response->assertSessionHas('success');

        $this->assertFalse(
            $period->is_active
        );
    }

    public function test_invalid_date_range_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.organization-periods.create')
            )
            ->post(
                route('admin.organization-periods.store'),
                [
                    'period_name' => '2026/2027',
                    'start_date' => '2027-01-01',
                    'end_date' => '2026-01-01',
                ]
            );

        $response->assertRedirect(
            route('admin.organization-periods.create')
        );

        $response->assertSessionHasErrors(
            'end_date'
        );

        $this->assertDatabaseMissing(
            'organization_periods',
            [
                'period_name' => '2026/2027',
            ]
        );
    }

    public function test_admin_can_update_period_without_changing_active_state_directly(): void
    {
        $admin = $this->admin();

        $period = $this->period([
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.organization-periods.update',
                    $period
                ),
                [
                    'period_name' => '2025-2026 Revisi',
                    'start_date' => '2025-02-01',
                    'end_date' => '2026-02-01',

                    // Seharusnya diabaikan.
                    'is_active' => false,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.organization-periods.edit',
                $period
            )
        );

        $period->refresh();

        $this->assertSame(
            '2025-2026 Revisi',
            $period->period_name
        );

        $this->assertSame(
            '2025-02-01',
            $period->start_date->format('Y-m-d')
        );

        $this->assertSame(
            '2026-02-01',
            $period->end_date->format('Y-m-d')
        );

        $this->assertTrue(
            $period->is_active
        );
    }

    public function test_duplicate_period_name_is_rejected(): void
    {
        $admin = $this->admin();

        $this->period([
            'period_name' => '2025/2026',
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.organization-periods.create')
            )
            ->post(
                route('admin.organization-periods.store'),
                [
                    'period_name' => '2025/2026',
                    'start_date' => '2026-01-01',
                    'end_date' => '2027-01-01',
                ]
            );

        $response->assertRedirect(
            route('admin.organization-periods.create')
        );

        $response->assertSessionHasErrors(
            'period_name'
        );

        $this->assertSame(
            1,
            OrganizationPeriod::where(
                'period_name',
                '2025/2026'
            )->count()
        );
    }

    public function test_activating_period_deactivates_previous_active_period(): void
    {
        $admin = $this->admin();

        $oldPeriod = $this->period([
            'period_name' => '2025/2026',
            'is_active' => true,
        ]);

        $newPeriod = $this->period([
            'period_name' => '2026/2027',
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'is_active' => false,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.organization-periods.activate',
                    $newPeriod
                )
            );

        $response->assertRedirect(
            route('admin.organization-periods.index')
        );

        $response->assertSessionHas('success');

        $this->assertFalse(
            $oldPeriod->fresh()->is_active
        );

        $this->assertTrue(
            $newPeriod->fresh()->is_active
        );

        $this->assertSame(
            1,
            OrganizationPeriod::active()->count()
        );
    }
}
<?php

namespace Tests\Feature\Http;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminScheduleHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function schedule(
        array $overrides = []
    ): Schedule {
        return Schedule::create(
            array_merge([
                'day_of_week' => 1,
                'time_start' => '18:00',
                'time_end' => '20:00',
                'location' => 'Lapangan ITPLN',
                'notes' => 'Latihan rutin.',
                'is_active' => true,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_schedule_admin_page(): void
    {
        $response = $this->get(
            route('admin.schedules.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_schedule_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.schedules.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_schedule_list(): void
    {
        $admin = $this->admin();

        $schedule = $this->schedule();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.schedules.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.schedules.index'
        );

        $response->assertSee(
            'Senin'
        );

        $response->assertSee(
            $schedule->location
        );
    }

    public function test_admin_can_create_schedule(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.schedules.store'),
                [
                    'day_of_week' => 5,
                    'time_start' => '18:00',
                    'time_end' => '21:00',
                    'location' => 'Lapangan ITPLN',
                    'notes' => 'Latihan Jumat.',
                    'is_active' => 1,
                ]
            );

        $response->assertRedirect(
            route('admin.schedules.index')
        );

        $response->assertSessionHas('success');

        $schedule = Schedule::query()
            ->where('day_of_week', 5)
            ->firstOrFail();

        $this->assertSame(
            5,
            $schedule->day_of_week
        );

        $this->assertSame(
            '18:00',
            substr($schedule->time_start, 0, 5)
        );

        $this->assertSame(
            '21:00',
            substr($schedule->time_end, 0, 5)
        );

        $this->assertSame(
            'Lapangan ITPLN',
            $schedule->location
        );

        $this->assertTrue(
            $schedule->is_active
        );
    }

    public function test_invalid_day_of_week_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.schedules.create')
            )
            ->post(
                route('admin.schedules.store'),
                [
                    'day_of_week' => 8,
                    'time_start' => '18:00',
                    'time_end' => '20:00',
                    'location' => 'Lapangan ITPLN',
                    'is_active' => 1,
                ]
            );

        $response->assertRedirect(
            route('admin.schedules.create')
        );

        $response->assertSessionHasErrors(
            'day_of_week'
        );

        $this->assertSame(
            0,
            Schedule::count()
        );
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.schedules.create')
            )
            ->post(
                route('admin.schedules.store'),
                [
                    'day_of_week' => 3,
                    'time_start' => '20:00',
                    'time_end' => '18:00',
                    'location' => 'Lapangan ITPLN',
                    'is_active' => 1,
                ]
            );

        $response->assertRedirect(
            route('admin.schedules.create')
        );

        $response->assertSessionHasErrors(
            'time_end'
        );

        $this->assertSame(
            0,
            Schedule::count()
        );
    }

    public function test_admin_can_update_schedule(): void
    {
        $admin = $this->admin();

        $schedule = $this->schedule();

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.schedules.update',
                    $schedule
                ),
                [
                    'day_of_week' => 6,
                    'time_start' => '08:00',
                    'time_end' => '10:30',
                    'location' => 'GOR ITPLN',
                    'notes' => 'Latihan akhir pekan.',
                    'is_active' => 1,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.schedules.edit',
                $schedule
            )
        );

        $response->assertSessionHas('success');

        $schedule->refresh();

        $this->assertSame(
            6,
            $schedule->day_of_week
        );

        $this->assertSame(
            '08:00',
            substr($schedule->time_start, 0, 5)
        );

        $this->assertSame(
            '10:30',
            substr($schedule->time_end, 0, 5)
        );

        $this->assertSame(
            'GOR ITPLN',
            $schedule->location
        );

        $this->assertSame(
            'Latihan akhir pekan.',
            $schedule->notes
        );

        $this->assertTrue(
            $schedule->is_active
        );
    }

    public function test_admin_can_deactivate_schedule(): void
    {
        $admin = $this->admin();

        $schedule = $this->schedule([
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.schedules.update',
                    $schedule
                ),
                [
                    'day_of_week' => $schedule->day_of_week,
                    'time_start' => substr(
                        $schedule->time_start,
                        0,
                        5
                    ),
                    'time_end' => substr(
                        $schedule->time_end,
                        0,
                        5
                    ),
                    'location' => $schedule->location,
                    'notes' => $schedule->notes,
                    'is_active' => 0,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.schedules.edit',
                $schedule
            )
        );

        $this->assertFalse(
            $schedule->fresh()->is_active
        );
    }

    public function test_admin_can_delete_schedule(): void
    {
        $admin = $this->admin();

        $schedule = $this->schedule();

        $scheduleId = $schedule->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.schedules.destroy',
                    $schedule
                )
            );

        $response->assertRedirect(
            route('admin.schedules.index')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseMissing(
            'schedules',
            [
                'id' => $scheduleId,
            ]
        );
    }
}
<?php

namespace Tests\Feature\Models;

use App\Models\Event;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EventStatusTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_future_event_is_upcoming(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        $event = new Event([
            'date_start' => now()->addDay(),
            'date_end' => now()->addDays(2),
        ]);

        $this->assertSame(
            Event::STATUS_UPCOMING,
            $event->status
        );
    }

    public function test_event_between_start_and_end_is_ongoing(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        $event = new Event([
            'date_start' => now()->subHour(),
            'date_end' => now()->addHour(),
        ]);

        $this->assertSame(
            Event::STATUS_ONGOING,
            $event->status
        );
    }

    public function test_past_event_is_completed(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        $event = new Event([
            'date_start' => now()->subDays(2),
            'date_end' => now()->subDay(),
        ]);

        $this->assertSame(
            Event::STATUS_COMPLETED,
            $event->status
        );
    }

    public function test_cancelled_event_has_priority_over_datetime_status(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        $event = new Event([
            'date_start' => now()->addDay(),
            'date_end' => now()->addDays(2),
            'cancelled_at' => now(),
        ]);

        $this->assertSame(
            Event::STATUS_CANCELLED,
            $event->status
        );
    }

    public function test_event_is_ongoing_exactly_at_start_time(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        $event = new Event([
            'date_start' => now(),
            'date_end' => now()->addHour(),
        ]);

        $this->assertSame(
            Event::STATUS_ONGOING,
            $event->status
        );
    }

    public function test_event_is_ongoing_exactly_at_end_time(): void
    {
        Carbon::setTestNow(
            Carbon::parse('2026-09-09 10:00:00', 'Asia/Jakarta')
        );

        $event = new Event([
            'date_start' => now()->subHour(),
            'date_end' => now(),
        ]);

        $this->assertSame(
            Event::STATUS_ONGOING,
            $event->status
        );
    }
}
<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        Schedule::updateOrCreate(
            [
                'day_of_week' => 1,
                'time_start' => '18:00:00',
                'time_end' => '22:00:00',
                'location' => 'Lapangan ITPLN',
            ],
            [
                'notes' => 'Latihan teknik dasar, teknik lanjutan, dan fisik.',
                'is_active' => true,
            ]
        );

        Schedule::updateOrCreate(
            [
                'day_of_week' => 5,
                'time_start' => '18:00:00',
                'time_end' => '22:00:00',
                'location' => 'Lapangan ITPLN',
            ],
            [
                'notes' => 'Latihan fisik dan conditioning atlet.',
                'is_active' => true,
            ]
        );
    }
}
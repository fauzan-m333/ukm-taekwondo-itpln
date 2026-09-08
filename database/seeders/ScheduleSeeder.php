<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        Schedule::create([
            'day' => 'Senin',
            'start_time' => '18:00',
            'end_time' => '22:00',
            'activity' => 'Latihan Rutin',
            'location' => 'Lapangan ITPLN',
            'description' => 'Latihan teknik dasar, teknik lanjutan, dan fisik.',
        ]);

        Schedule::create([
            'day' => 'Jumat',
            'start_time' => '18:00',
            'end_time' => '22:00',
            'activity' => 'Latihan Fisik',
            'location' => 'Lapangan ITPLN',
            'description' => 'Latihan fisik dan conditioning atlet.',
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        Activity::create([
            'title' => 'Latihan Rutin',
            'category' => 'Latihan',
            'description' => 'Latihan rutin Taekwondo untuk meningkatkan teknik, fisik, mental, dan kedisiplinan anggota.',
            'activity_date' => '2026-08-18',
            'location' => 'Lapangan ITPLN',
        ]);

        Activity::create([
            'title' => 'Kejuaraan Taekwondo',
            'category' => 'Kompetisi',
            'description' => 'Mengikuti kompetisi Taekwondo untuk mengembangkan pengalaman dan prestasi atlet.',
            'activity_date' => '2026-09-20',
            'location' => 'Jakarta',
        ]);

        Activity::create([
            'title' => 'Open Recruitment',
            'category' => 'Organisasi',
            'description' => 'Penerimaan mahasiswa baru untuk bergabung dengan UKM Taekwondo ITPLN.',
            'activity_date' => '2026-09-01',
            'location' => 'Institut Teknologi PLN',
        ]);
    }
}
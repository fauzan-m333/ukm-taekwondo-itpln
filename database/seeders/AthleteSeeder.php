<?php

namespace Database\Seeders;

use App\Models\Athlete;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AthleteSeeder extends Seeder
{
    public function run(): void
    {
        $athletes = [
            [
                'name' => 'Fauzan',
                'gender' => 'L',
                'belt_level' => null,
                'join_date' => null,
                'status' => Athlete::STATUS_ACTIVE,
                'bio' => 'Atlet UKM Taekwondo ITPLN.',
            ],
            [
                'name' => 'Domiyyan',
                'gender' => 'L',
                'belt_level' => null,
                'join_date' => null,
                'status' => Athlete::STATUS_ACTIVE,
                'bio' => 'Atlet UKM Taekwondo ITPLN.',
            ],
            [
                'name' => 'Alexandra',
                'gender' => 'P',
                'belt_level' => null,
                'join_date' => null,
                'status' => Athlete::STATUS_ACTIVE,
                'bio' => 'Atlet UKM Taekwondo ITPLN.',
            ],
        ];

        foreach ($athletes as $athlete) {
            Athlete::updateOrCreate(
                [
                    'slug' => Str::slug($athlete['name']),
                ],
                [
                    ...$athlete,
                    'photo' => null,
                ]
            );
        }
    }
}
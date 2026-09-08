<?php

namespace Database\Seeders;

use App\Models\Athlete;
use Illuminate\Database\Seeder;

class AthleteSeeder extends Seeder
{
    public function run(): void
    {
        Athlete::create([
            'name' => 'Fauzan',
            'nim' => '202431146',
            'gender' => 'Putra',
            'category' => 'Kyorugi',
            'weight_class' => '-68 Kg',
            'achievement' => 'Juara 1 Kejuaraan Taekwondo',
        ]);

        Athlete::create([
            'name' => 'Domiyyan',
            'nim' => '123457',
            'gender' => 'Putra',
            'category' => 'Kyorugi',
            'weight_class' => '-63 Kg',
            'achievement' => 'Juara 2 Kejuaraan Taekwondo',
        ]);

        Athlete::create([
            'name' => 'Alexandra',
            'nim' => '123458',
            'gender' => 'Putri',
            'category' => 'Kyorugi',
            'weight_class' => '-53 Kg',
            'achievement' => 'Juara 3 Kejuaraan Taekwondo',
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('super-admin.name');
        $email = config('super-admin.email');
        $password = config('super-admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'SUPER_ADMIN_EMAIL dan SUPER_ADMIN_PASSWORD harus diatur di file .env.'
            );
        }

        User::updateOrCreate(
            [
                'email' => $email,
            ],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => User::ROLE_SUPER_ADMIN,
                'is_active' => true,
            ]
        );
    }
}
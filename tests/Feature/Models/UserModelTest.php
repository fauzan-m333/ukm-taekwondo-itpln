<?php

namespace Tests\Feature\Models;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_super_admin_is_recognized_as_super_admin_and_admin(): void
    {
        $user = new User([
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->assertTrue($user->isSuperAdmin());
        $this->assertTrue($user->isAdmin());
    }

    public function test_admin_is_recognized_as_admin_but_not_super_admin(): void
    {
        $user = new User([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isSuperAdmin());
    }

    public function test_unknown_role_is_not_recognized_as_admin(): void
    {
        $user = new User([
            'role' => 'unknown',
        ]);

        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isSuperAdmin());
    }

    public function test_is_active_is_cast_to_boolean(): void
    {
        $activeUser = new User([
            'is_active' => 1,
        ]);

        $inactiveUser = new User([
            'is_active' => 0,
        ]);

        $this->assertTrue($activeUser->is_active);
        $this->assertFalse($inactiveUser->is_active);
    }

    public function test_password_is_automatically_hashed(): void
    {
        $user = new User([
            'password' => 'secret-password',
        ]);

        $this->assertNotSame(
            'secret-password',
            $user->password
        );

        $this->assertTrue(
            Hash::check('secret-password', $user->password)
        );
    }

    public function test_user_factory_defaults_to_active_admin(): void
    {
        $user = User::factory()->make();

        $this->assertSame(
            User::ROLE_ADMIN,
            $user->role
        );

        $this->assertTrue($user->is_active);
    }

    public function test_user_factory_super_admin_state_works(): void
    {
        $user = User::factory()
            ->superAdmin()
            ->make();

        $this->assertSame(
            User::ROLE_SUPER_ADMIN,
            $user->role
        );

        $this->assertTrue($user->is_active);
    }

    public function test_user_factory_inactive_state_works(): void
    {
        $user = User::factory()
            ->inactive()
            ->make();

        $this->assertFalse($user->is_active);
    }
}
<?php

namespace Tests\Feature\Seeders;

use App\Models\User;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SuperAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    private const TEST_NAME = 'Super Admin Test';
    private const TEST_EMAIL = 'superadmin@test.local';
    private const TEST_PASSWORD = 'Strong-Test-Password-123!';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'super-admin.name' => self::TEST_NAME,
            'super-admin.email' => self::TEST_EMAIL,
            'super-admin.password' => self::TEST_PASSWORD,
        ]);
    }

    public function test_super_admin_seeder_creates_active_super_admin(): void
    {
        $this->seed(SuperAdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'name' => self::TEST_NAME,
            'email' => self::TEST_EMAIL,
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);
    }

    public function test_super_admin_password_is_hashed_correctly(): void
    {
        $this->seed(SuperAdminSeeder::class);

        $user = User::where('email', self::TEST_EMAIL)
            ->firstOrFail();

        $this->assertNotSame(
            self::TEST_PASSWORD,
            $user->password
        );

        $this->assertTrue(
            Hash::check(
                self::TEST_PASSWORD,
                $user->password
            )
        );
    }

    public function test_super_admin_seeder_is_idempotent(): void
    {
        $this->seed(SuperAdminSeeder::class);
        $this->seed(SuperAdminSeeder::class);

        $this->assertSame(
            1,
            User::where('email', self::TEST_EMAIL)->count()
        );
    }

    public function test_super_admin_seeder_rejects_missing_credentials(): void
    {
        config([
            'super-admin.email' => null,
            'super-admin.password' => null,
        ]);

        $this->expectException(RuntimeException::class);

        $this->seed(SuperAdminSeeder::class);
    }
}
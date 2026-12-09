<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_active_admin_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@test.local',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_active_super_admin_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'superadmin@test.local',
            'password' => 'password123',
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'superadmin@test.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_admin_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'inactive@test.local',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'inactive@test.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_active_user_without_admin_role_cannot_login_to_admin_area(): void
    {
        User::factory()->create([
            'email' => 'nonadmin@test.local',
            'password' => 'password123',
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'nonadmin@test.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'admin@test.local',
            'password' => 'correct-password',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@test.local',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_admin_can_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/admin');

        $response->assertOk();
    }

    public function test_authenticated_super_admin_can_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/admin');

        $response->assertOk();
    }

    public function test_authenticated_non_admin_receives_forbidden_response(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/admin');

        $response->assertForbidden();
    }

    public function test_admin_is_logged_out_if_account_becomes_inactive(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $user->update([
            'is_active' => false,
        ]);

        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_authenticated_admin_can_logout(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/logout');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
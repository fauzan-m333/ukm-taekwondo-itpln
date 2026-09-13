<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_admin_is_redirected_away_from_login_page(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/login');

        $response->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_admin_cannot_submit_login_again(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

        $response->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_cannot_access_logout_endpoint(): void
    {
        $response = $this->post('/logout');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_successful_login_regenerates_session_id(): void
    {
        User::factory()->create([
            'email' => 'session@test.local',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->withSession([
            'session_probe' => 'before-login',
        ]);

        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'session@test.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin');

        $newSessionId = session()->getId();

        $this->assertNotSame(
            $oldSessionId,
            $newSessionId
        );

        $this->assertAuthenticated();
    }

    public function test_logout_invalidates_existing_session_data(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $response = $this
            ->withSession([
                'private_admin_value' => 'secret',
            ])
            ->post('/logout');

        $response->assertRedirect(route('login'));

        $response->assertSessionMissing(
            'private_admin_value'
        );

        $this->assertGuest();
    }

    public function test_login_validation_rejects_invalid_input(): void
    {
        $response = $this
            ->from('/login')
            ->post('/login', [
                'email' => 'bukan-email',
                'password' => '',
            ]);

        $response->assertRedirect('/login');

        $response->assertSessionHasErrors([
            'email',
            'password',
        ]);

        $this->assertGuest();
    }
}
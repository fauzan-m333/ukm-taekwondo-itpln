<?php

namespace Tests\Feature\Http;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessageHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function message(
        array $overrides = []
    ): ContactMessage {
        return ContactMessage::create(
            array_merge([
                'name' => 'Pengunjung Website',
                'email' => 'pengunjung@example.com',
                'subject' => 'Informasi Latihan',
                'message' => 'Saya ingin mengetahui jadwal latihan.',
                'is_read' => false,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_contact_message_admin_page(): void
    {
        $response = $this->get(
            route('admin.contact-messages.index')
        );

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_contact_message_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.contact-messages.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_contact_message_list(): void
    {
        $admin = $this->admin();

        $message = $this->message();

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.contact-messages.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.contact-messages.index'
        );

        $response->assertSee(
            $message->name
        );

        $response->assertSee(
            $message->email
        );

        $response->assertSee(
            $message->subject
        );
    }

    public function test_active_admin_can_view_contact_message_detail(): void
    {
        $admin = $this->admin();

        $message = $this->message();

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.contact-messages.show',
                    $message
                )
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.contact-messages.show'
        );

        $response->assertSee(
            $message->name
        );

        $response->assertSee(
            $message->email
        );

        $response->assertSee(
            $message->message
        );
    }

    public function test_admin_can_mark_message_as_read(): void
    {
        $admin = $this->admin();

        $message = $this->message([
            'is_read' => false,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.contact-messages.read',
                    $message
                )
            );

        $response->assertRedirect(
            route(
                'admin.contact-messages.show',
                $message
            )
        );

        $response->assertSessionHas('success');

        $this->assertTrue(
            $message->fresh()->is_read
        );
    }

    public function test_admin_can_mark_message_as_unread(): void
    {
        $admin = $this->admin();

        $message = $this->message([
            'is_read' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.contact-messages.unread',
                    $message
                )
            );

        $response->assertRedirect(
            route(
                'admin.contact-messages.show',
                $message
            )
        );

        $response->assertSessionHas('success');

        $this->assertFalse(
            $message->fresh()->is_read
        );
    }

    public function test_mark_read_and_unread_actions_are_idempotent(): void
    {
        $admin = $this->admin();

        $message = $this->message([
            'is_read' => true,
        ]);

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.contact-messages.read',
                    $message
                )
            )
            ->assertRedirect(
                route(
                    'admin.contact-messages.show',
                    $message
                )
            );

        $this->assertTrue(
            $message->fresh()->is_read
        );

        $message->update([
            'is_read' => false,
        ]);

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.contact-messages.unread',
                    $message
                )
            )
            ->assertRedirect(
                route(
                    'admin.contact-messages.show',
                    $message
                )
            );

        $this->assertFalse(
            $message->fresh()->is_read
        );
    }

    public function test_contact_message_content_is_escaped_in_detail_view(): void
    {
        $admin = $this->admin();

        $message = $this->message([
            'message' => '<script>alert("xss")</script>',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.contact-messages.show',
                    $message
                )
            );

        $response->assertOk();

        $response->assertDontSee(
            '<script>alert("xss")</script>',
            false
        );

        $response->assertSee(
            '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;',
            false
        );
    }

    public function test_admin_can_delete_contact_message_permanently(): void
    {
        $admin = $this->admin();

        $message = $this->message();

        $messageId = $message->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.contact-messages.destroy',
                    $message
                )
            );

        $response->assertRedirect(
            route('admin.contact-messages.index')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseMissing(
            'contact_messages',
            [
                'id' => $messageId,
            ]
        );
    }
}
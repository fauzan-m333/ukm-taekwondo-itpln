<?php

namespace Tests\Feature\Http;

use App\Models\OrganizationMember;
use App\Models\OrganizationPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOrganizationMemberHttpTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()
            ->admin()
            ->create();
    }

    private function period(
        array $overrides = []
    ): OrganizationPeriod {
        return OrganizationPeriod::create(
            array_merge([
                'period_name' => '2026/2027',
                'start_date' => '2026-01-01',
                'end_date' => '2027-01-01',
                'is_active' => true,
            ], $overrides)
        );
    }

    private function member(
        OrganizationPeriod $period,
        array $overrides = []
    ): OrganizationMember {
        return OrganizationMember::create(
            array_merge([
                'period_id' => $period->id,
                'name' => 'Fauzan Mubarak',
                'position' => 'Ketua',
                'photo' => null,
                'sort_order' => 1,
            ], $overrides)
        );
    }

    public function test_guest_cannot_access_organization_member_admin_page(): void
    {
        $response = $this->get(
            route('admin.organization-members.index')
        );

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_organization_member_admin_page(): void
    {
        $user = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('admin.organization-members.index')
            );

        $response->assertForbidden();
    }

    public function test_active_admin_can_view_organization_member_list(): void
    {
        $admin = $this->admin();
        $period = $this->period();
        $member = $this->member($period);

        $response = $this
            ->actingAs($admin)
            ->get(
                route('admin.organization-members.index')
            );

        $response->assertOk();

        $response->assertViewIs(
            'admin.organization-members.index'
        );

        $response->assertSee($member->name);
        $response->assertSee($member->position);
        $response->assertSee($period->period_name);
    }

    public function test_admin_can_create_organization_member(): void
    {
        $admin = $this->admin();
        $period = $this->period();

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.organization-members.store'),
                [
                    'period_id' => $period->id,
                    'name' => 'Budi Santoso',
                    'position' => 'Sekretaris',
                    'sort_order' => 2,
                ]
            );

        $response->assertRedirect(
            route('admin.organization-members.index')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseHas(
            'organization_members',
            [
                'period_id' => $period->id,
                'name' => 'Budi Santoso',
                'position' => 'Sekretaris',
                'sort_order' => 2,
            ]
        );
    }

    public function test_invalid_period_is_rejected(): void
    {
        $admin = $this->admin();

        $response = $this
            ->actingAs($admin)
            ->from(
                route('admin.organization-members.create')
            )
            ->post(
                route('admin.organization-members.store'),
                [
                    'period_id' => 999999,
                    'name' => 'Budi Santoso',
                    'position' => 'Sekretaris',
                    'sort_order' => 1,
                ]
            );

        $response->assertRedirect(
            route('admin.organization-members.create')
        );

        $response->assertSessionHasErrors('period_id');

        $this->assertSame(
            0,
            OrganizationMember::count()
        );
    }

    public function test_admin_can_upload_member_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $period = $this->period();

        $photo = UploadedFile::fake()
            ->image('pengurus.jpg', 600, 600);

        $response = $this
            ->actingAs($admin)
            ->post(
                route('admin.organization-members.store'),
                [
                    'period_id' => $period->id,
                    'name' => 'Andi Wijaya',
                    'position' => 'Bendahara',
                    'sort_order' => 3,
                    'photo' => $photo,
                ]
            );

        $response->assertRedirect(
            route('admin.organization-members.index')
        );

        $member = OrganizationMember::query()
            ->where('name', 'Andi Wijaya')
            ->firstOrFail();

        $this->assertNotNull($member->photo);

        Storage::disk('public')->assertExists(
            $member->photo
        );
    }

    public function test_admin_can_update_organization_member(): void
    {
        $admin = $this->admin();

        $firstPeriod = $this->period([
            'period_name' => '2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2026-01-01',
            'is_active' => false,
        ]);

        $secondPeriod = $this->period([
            'period_name' => '2026/2027',
        ]);

        $member = $this->member($firstPeriod);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.organization-members.update',
                    $member
                ),
                [
                    'period_id' => $secondPeriod->id,
                    'name' => 'Fauzan Mubarak Revisi',
                    'position' => 'Wakil Ketua',
                    'sort_order' => 2,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.organization-members.edit',
                $member
            )
        );

        $response->assertSessionHas('success');

        $member->refresh();

        $this->assertSame(
            $secondPeriod->id,
            $member->period_id
        );

        $this->assertSame(
            'Fauzan Mubarak Revisi',
            $member->name
        );

        $this->assertSame(
            'Wakil Ketua',
            $member->position
        );

        $this->assertSame(
            2,
            $member->sort_order
        );
    }

    public function test_replacing_photo_deletes_old_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $period = $this->period();

        $oldPhoto = 'organization-members/old-photo.jpg';

        Storage::disk('public')->put(
            $oldPhoto,
            'old-photo-content'
        );

        $member = $this->member(
            $period,
            [
                'photo' => $oldPhoto,
            ]
        );

        $newPhoto = UploadedFile::fake()
            ->image('new-photo.jpg', 600, 600);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.organization-members.update',
                    $member
                ),
                [
                    'period_id' => $period->id,
                    'name' => $member->name,
                    'position' => $member->position,
                    'sort_order' => $member->sort_order,
                    'photo' => $newPhoto,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.organization-members.edit',
                $member
            )
        );

        $member->refresh();

        Storage::disk('public')->assertMissing(
            $oldPhoto
        );

        Storage::disk('public')->assertExists(
            $member->photo
        );

        $this->assertNotSame(
            $oldPhoto,
            $member->photo
        );
    }

    public function test_admin_can_remove_existing_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $period = $this->period();

        $photoPath = 'organization-members/photo.jpg';

        Storage::disk('public')->put(
            $photoPath,
            'photo-content'
        );

        $member = $this->member(
            $period,
            [
                'photo' => $photoPath,
            ]
        );

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.organization-members.update',
                    $member
                ),
                [
                    'period_id' => $period->id,
                    'name' => $member->name,
                    'position' => $member->position,
                    'sort_order' => $member->sort_order,
                    'remove_photo' => 1,
                ]
            );

        $response->assertRedirect(
            route(
                'admin.organization-members.edit',
                $member
            )
        );

        $member->refresh();

        $this->assertNull(
            $member->photo
        );

        Storage::disk('public')->assertMissing(
            $photoPath
        );
    }

    public function test_admin_can_delete_member_and_photo(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $period = $this->period();

        $photoPath = 'organization-members/delete-me.jpg';

        Storage::disk('public')->put(
            $photoPath,
            'photo-content'
        );

        $member = $this->member(
            $period,
            [
                'photo' => $photoPath,
            ]
        );

        $memberId = $member->id;

        $response = $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.organization-members.destroy',
                    $member
                )
            );

        $response->assertRedirect(
            route('admin.organization-members.index')
        );

        $response->assertSessionHas('success');

        $this->assertDatabaseMissing(
            'organization_members',
            [
                'id' => $memberId,
            ]
        );

        Storage::disk('public')->assertMissing(
            $photoPath
        );
    }
}
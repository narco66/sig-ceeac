<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        $this->actingAsContributor();

        $this->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_users_index(): void
    {
        $this->actingAsAdmin();

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertViewIs('admin.users.index');
    }

    public function test_admin_can_create_user(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('admin.users.store'), [
            'name'                  => 'Jean Dupont',
            'email'                 => 'jean.dupont@sig-ceeac.org',
            'password'              => 'SecurePass@2026!',
            'password_confirmation' => 'SecurePass@2026!',
            'role'                  => 'contributor',
            'is_active'             => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'name'  => 'Jean Dupont',
            'email' => 'jean.dupont@sig-ceeac.org',
        ]);

        $user = User::where('email', 'jean.dupont@sig-ceeac.org')->first();
        $this->assertTrue($user->hasRole('contributor'));
        $response->assertSessionMissing('generated_password');
    }

    public function test_admin_can_create_user_with_generated_password(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('admin.users.store'), [
            'name'      => 'Marie Test',
            'email'     => 'marie.test@sig-ceeac.org',
            'role'      => 'reader',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('generated_password', fn ($password) => is_string($password) && strlen($password) >= 8);

        $user = User::where('email', 'marie.test@sig-ceeac.org')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('reader'));
        $this->assertNotEmpty($user->password);
    }

    public function test_admin_can_toggle_user_active_status(): void
    {
        $admin = $this->actingAsAdmin();
        $user  = User::factory()->create(['is_active' => true]);
        $user->assignRole('reader');

        $this->patch(route('admin.users.toggle', $user))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id'        => $user->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_cannot_deactivate_self(): void
    {
        $admin = $this->actingAsAdmin();

        $this->patch(route('admin.users.toggle', $admin))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_admin_can_update_user(): void
    {
        $this->actingAsAdmin();
        $user = User::factory()->create();
        $user->assignRole('reader');

        $this->put(route('admin.users.update', $user), [
            'name'      => 'Nom modifie',
            'email'     => $user->email,
            'role'      => 'contributor',
            'is_active' => true,
        ])->assertRedirect(route('admin.users.show', $user));

        $this->assertDatabaseHas('users', [
            'id'   => $user->id,
            'name' => 'Nom modifie',
        ]);
        $this->assertTrue($user->fresh()->hasRole('contributor'));
    }

    public function test_email_must_be_unique_on_create(): void
    {
        $this->actingAsAdmin();
        $existing = User::factory()->create(['email' => 'exist@test.com']);

        $this->post(route('admin.users.store'), [
            'name'                  => 'Test',
            'email'                 => 'exist@test.com',
            'password'              => 'SecurePass@2026!',
            'password_confirmation' => 'SecurePass@2026!',
            'role'                  => 'reader',
            'is_active'             => true,
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_delete_user(): void
    {
        $this->actingAsAdmin();
        $user = User::factory()->create();
        $user->assignRole('reader');

        $this->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_admin_can_view_roles_index(): void
    {
        $this->actingAsAdmin();

        $this->get(route('admin.roles.index'))
            ->assertOk()
            ->assertViewIs('admin.roles.index');
    }

    public function test_admin_can_view_audit_log(): void
    {
        $this->actingAsAdmin();

        $this->get(route('admin.audit.index'))
            ->assertOk()
            ->assertViewIs('admin.audit.index');
    }
}

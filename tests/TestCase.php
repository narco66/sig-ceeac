<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    /**
     * Crée les rôles et permissions essentiels.
     * À appeler dans setUp() des classes qui utilisent RefreshDatabase.
     */
    protected function seedRolesAndPermissions(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view-users', 'create-users', 'edit-users', 'delete-users', 'manage-users',
            'manage-roles', 'assign-roles',
            'view-countries', 'manage-countries',
            'view-organisations', 'create-organisations', 'edit-organisations', 'delete-organisations',
            'view-layers', 'create-layers', 'edit-layers', 'delete-layers',
            'submit-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
            'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets',
            'submit-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents',
            'submit-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            'manage-geoserver', 'view-services',
            'view-maps', 'create-maps',
            'view-analytics', 'export-data',
            'view-audit', 'manage-settings', 'view-logs',
            'use-api', 'manage-api-tokens',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'manage-users', 'manage-roles', 'assign-roles',
            'view-countries', 'manage-countries',
            'view-organisations', 'create-organisations', 'edit-organisations', 'delete-organisations',
            'view-layers', 'create-layers', 'edit-layers', 'delete-layers',
            'submit-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
            'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets',
            'submit-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents',
            'submit-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            'manage-geoserver', 'view-services',
            'view-analytics', 'export-data',
            'view-audit', 'manage-settings',
        ]);

        $validator = Role::firstOrCreate(['name' => 'validator', 'guard_name' => 'web']);
        $validator->syncPermissions([
            'view-countries', 'view-organisations',
            'view-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
            'view-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
            'view-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
            'view-projects', 'view-audit',
        ]);

        $contributor = Role::firstOrCreate(['name' => 'contributor', 'guard_name' => 'web']);
        $contributor->syncPermissions([
            'view-countries', 'view-organisations',
            'view-layers', 'create-layers', 'edit-layers', 'delete-layers', 'submit-layers', 'download-layers',
            'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets', 'submit-datasets', 'download-datasets',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents', 'submit-documents', 'download-documents',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
        ]);

        $reader = Role::firstOrCreate(['name' => 'reader', 'guard_name' => 'web']);
        $reader->syncPermissions([
            'view-countries', 'view-organisations',
            'view-layers', 'download-layers',
            'view-datasets', 'download-datasets',
            'view-documents', 'download-documents',
            'view-projects',
        ]);

        Role::firstOrCreate(['name' => 'guest', 'guard_name' => 'web']);
    }

    // ── Helpers d'authentification ───────────────────────────────────────────

    protected function actingAsSuperAdmin(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('super-admin');
        return $this->actingAs($user) ? $user : $user;
    }

    protected function actingAsAdmin(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('admin');
        $this->actingAs($user);
        return $user;
    }

    protected function actingAsValidator(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('validator');
        $this->actingAs($user);
        return $user;
    }

    protected function actingAsContributor(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('contributor');
        $this->actingAs($user);
        return $user;
    }

    protected function actingAsReader(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('reader');
        $this->actingAs($user);
        return $user;
    }
}

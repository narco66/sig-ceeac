<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view-users', 'create-users', 'edit-users', 'delete-users', 'manage-users',
            'manage-roles', 'assign-roles',
            'view-countries', 'manage-countries',
            'view-organisations', 'create-organisations', 'edit-organisations', 'delete-organisations',
            'view-layers', 'create-layers', 'edit-layers', 'delete-layers', 'submit-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
            'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets', 'submit-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents', 'submit-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            'manage-geoserver', 'view-services',
            'view-maps', 'create-maps', 'edit-maps', 'delete-maps', 'publish-maps',
            'view-analytics', 'export-data',
            'view-audit', 'manage-settings', 'view-logs',
            'import-data', 'manage-imports',
            'use-api', 'manage-api-tokens',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $allPermissions = Permission::pluck('name')->all();

        $rolePermissions = [
            'super-admin' => $allPermissions,
            'admin' => [
                'view-users', 'create-users', 'edit-users', 'delete-users', 'manage-users',
                'manage-roles', 'assign-roles', 'view-countries', 'manage-countries',
                'view-organisations', 'create-organisations', 'edit-organisations', 'delete-organisations',
                'view-layers', 'create-layers', 'edit-layers', 'delete-layers', 'submit-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
                'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets', 'submit-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
                'view-documents', 'create-documents', 'edit-documents', 'delete-documents', 'submit-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
                'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
                'manage-geoserver', 'view-services', 'view-maps', 'create-maps', 'edit-maps', 'delete-maps', 'publish-maps',
                'view-analytics', 'export-data', 'view-audit', 'manage-settings', 'view-logs',
                'import-data', 'manage-imports', 'use-api', 'manage-api-tokens',
            ],
            'validator' => [
                'view-countries', 'view-organisations',
                'view-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
                'view-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
                'view-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
                'view-projects', 'view-services', 'view-maps', 'create-maps', 'edit-maps',
                'view-analytics', 'export-data', 'view-audit', 'use-api',
            ],
            'contributor' => [
                'view-countries', 'view-organisations',
                'view-layers', 'create-layers', 'edit-layers', 'delete-layers', 'submit-layers', 'download-layers',
                'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets', 'submit-datasets', 'download-datasets',
                'view-documents', 'create-documents', 'edit-documents', 'delete-documents', 'submit-documents', 'download-documents',
                'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
                'view-services', 'view-maps', 'create-maps', 'view-analytics', 'import-data', 'use-api',
            ],
            'reader' => [
                'view-countries', 'view-organisations',
                'view-layers', 'download-layers', 'view-datasets', 'download-datasets',
                'view-documents', 'download-documents', 'view-projects',
                'view-services', 'view-maps', 'view-analytics', 'use-api',
            ],
            'regional-manager' => [
                'view-countries', 'view-organisations', 'view-layers', 'view-datasets', 'view-documents',
                'view-projects', 'view-services', 'view-maps', 'view-analytics', 'export-data', 'use-api',
            ],
            'country-focal' => [
                'view-countries', 'view-organisations',
                'view-layers', 'create-layers', 'edit-layers', 'submit-layers', 'download-layers',
                'view-datasets', 'create-datasets', 'edit-datasets', 'submit-datasets', 'download-datasets',
                'view-documents', 'create-documents', 'edit-documents', 'submit-documents', 'download-documents',
                'view-projects', 'create-projects', 'edit-projects',
                'view-services', 'view-maps', 'view-analytics', 'import-data', 'use-api',
            ],
            'analyst' => [
                'view-countries', 'view-organisations', 'view-layers', 'download-layers',
                'view-datasets', 'download-datasets', 'view-documents', 'download-documents',
                'view-projects', 'view-services', 'view-maps', 'view-analytics', 'export-data', 'use-api',
            ],
            'operator' => [
                'view-countries', 'view-organisations',
                'view-layers', 'create-layers', 'edit-layers', 'submit-layers',
                'view-datasets', 'create-datasets', 'edit-datasets', 'submit-datasets',
                'view-documents', 'create-documents', 'edit-documents', 'submit-documents',
                'view-projects', 'view-maps', 'import-data', 'use-api',
            ],
            'decision-maker' => [
                'view-countries', 'view-organisations', 'view-layers', 'view-datasets', 'view-documents',
                'view-projects', 'view-services', 'view-maps', 'view-analytics', 'export-data', 'use-api',
            ],
            'observer' => [
                'view-countries', 'view-organisations', 'view-layers', 'view-datasets',
                'view-documents', 'view-projects', 'view-services', 'view-maps', 'view-analytics',
            ],
            'guest' => [
                'view-countries', 'view-layers', 'view-datasets', 'view-documents', 'view-maps',
            ],
        ];

        foreach ($rolePermissions as $roleName => $assignedPermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($assignedPermissions);
        }
    }
}

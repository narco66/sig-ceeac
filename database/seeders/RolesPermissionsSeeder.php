<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permissions ───────────────────────────────────────────────────────
        $permissions = [
            // Users
            'view-users', 'create-users', 'edit-users', 'delete-users', 'manage-users',
            // Roles
            'manage-roles', 'assign-roles',
            // Countries
            'view-countries', 'manage-countries',
            // Organisations
            'view-organisations', 'create-organisations', 'edit-organisations', 'delete-organisations',
            // Layers
            'view-layers', 'create-layers', 'edit-layers', 'delete-layers',
            'submit-layers', 'review-layers', 'validate-layers', 'publish-layers',
            'download-layers',
            // Datasets
            'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets',
            'submit-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets',
            'download-datasets',
            // Documents
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents',
            'submit-documents', 'review-documents', 'validate-documents', 'publish-documents',
            'download-documents',
            // Projects
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            // GeoServer
            'manage-geoserver', 'view-services',
            // Map views
            'view-maps', 'create-maps', 'edit-maps', 'delete-maps', 'publish-maps',
            // Analytics & Exports
            'view-analytics', 'export-data',
            // Admin
            'view-audit', 'manage-settings', 'view-logs',
            // API
            'use-api', 'manage-api-tokens',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ── Roles ──────────────────────────────────────────────────────────────

        // Super Admin — accès total
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Admin CEEAC — gestion de la plateforme
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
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
            'view-maps', 'create-maps', 'edit-maps', 'delete-maps', 'publish-maps',
            'view-analytics', 'export-data',
            'view-audit', 'manage-settings', 'view-logs',
            'use-api', 'manage-api-tokens',
        ]);

        // Validateur — valide et publie les données
        $validator = Role::firstOrCreate(['name' => 'validator', 'guard_name' => 'web']);
        $validator->syncPermissions([
            'view-users',
            'view-countries',
            'view-organisations',
            'view-layers', 'review-layers', 'validate-layers', 'publish-layers', 'download-layers',
            'view-datasets', 'review-datasets', 'validate-datasets', 'publish-datasets', 'download-datasets',
            'view-documents', 'review-documents', 'validate-documents', 'publish-documents', 'download-documents',
            'view-projects',
            'view-services',
            'view-maps', 'create-maps', 'edit-maps',
            'view-analytics', 'export-data',
            'view-audit',
            'use-api',
        ]);

        // Contributeur — crée et soumet des données
        $contributor = Role::firstOrCreate(['name' => 'contributor', 'guard_name' => 'web']);
        $contributor->syncPermissions([
            'view-countries',
            'view-organisations',
            'view-layers', 'create-layers', 'edit-layers', 'delete-layers', 'submit-layers', 'download-layers',
            'view-datasets', 'create-datasets', 'edit-datasets', 'delete-datasets', 'submit-datasets', 'download-datasets',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents', 'submit-documents', 'download-documents',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            'view-services',
            'view-maps', 'create-maps',
            'view-analytics',
            'use-api',
        ]);

        // Lecteur — consultation uniquement
        $reader = Role::firstOrCreate(['name' => 'reader', 'guard_name' => 'web']);
        $reader->syncPermissions([
            'view-countries',
            'view-organisations',
            'view-layers', 'download-layers',
            'view-datasets', 'download-datasets',
            'view-documents', 'download-documents',
            'view-projects',
            'view-services',
            'view-maps',
            'view-analytics',
            'use-api',
        ]);

        // Invité — accès public minimal
        $guest = Role::firstOrCreate(['name' => 'guest', 'guard_name' => 'web']);
        $guest->syncPermissions([
            'view-countries',
            'view-layers',
            'view-datasets',
            'view-documents',
            'view-maps',
        ]);

        $this->command->info('Rôles et permissions créés avec succès.');
    }
}

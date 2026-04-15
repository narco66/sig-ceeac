<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@sig-ceeac.org'],
            [
                'name'       => 'Administrateur SIG-CEEAC',
                'first_name' => 'Admin',
                'last_name'  => 'CEEAC',
                'email'      => 'admin@sig-ceeac.org',
                'password'   => Hash::make('SIG-CEEAC@2026!'),
                'is_active'  => true,
                'preferred_language' => 'fr',
                'email_verified_at'  => now(),
            ]
        );
        $superAdmin->assignRole('super-admin');

        // Admin fonctionnel
        $admin = User::firstOrCreate(
            ['email' => 'admin.fonctionnel@sig-ceeac.org'],
            [
                'name'       => 'Admin Fonctionnel',
                'first_name' => 'Fonctionnel',
                'last_name'  => 'Admin',
                'password'   => Hash::make('Admin@CEEAC2026!'),
                'is_active'  => true,
                'preferred_language' => 'fr',
                'email_verified_at'  => now(),
            ]
        );
        $admin->assignRole('admin');

        // Validateur de test
        $validator = User::firstOrCreate(
            ['email' => 'validateur@sig-ceeac.org'],
            [
                'name'       => 'Validateur Test',
                'first_name' => 'Jean',
                'last_name'  => 'Validateur',
                'password'   => Hash::make('Validateur@2026!'),
                'is_active'  => true,
                'preferred_language' => 'fr',
                'email_verified_at'  => now(),
            ]
        );
        $validator->assignRole('validator');

        // Contributeur de test
        $contributor = User::firstOrCreate(
            ['email' => 'contributeur@sig-ceeac.org'],
            [
                'name'       => 'Contributeur Test',
                'first_name' => 'Pierre',
                'last_name'  => 'Contributeur',
                'password'   => Hash::make('Contrib@2026!'),
                'is_active'  => true,
                'preferred_language' => 'fr',
                'email_verified_at'  => now(),
            ]
        );
        $contributor->assignRole('contributor');

        $this->command->info('Utilisateurs administrateurs créés.');
        $this->command->line('  admin@sig-ceeac.org / SIG-CEEAC@2026!');
    }
}

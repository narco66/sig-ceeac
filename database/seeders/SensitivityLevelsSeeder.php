<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SensitivityLevelsSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['code' => 'PUBLIC',     'name' => 'Public',              'color_hex' => '#28a745', 'access_level' => 1, 'requires_approval' => false, 'description' => 'Données librement accessibles à tous'],
            ['code' => 'INTERNE',    'name' => 'Interne',             'color_hex' => '#17a2b8', 'access_level' => 2, 'requires_approval' => false, 'description' => 'Accessible aux utilisateurs connectés'],
            ['code' => 'RESTREINT',  'name' => 'Restreint',           'color_hex' => '#ffc107', 'access_level' => 3, 'requires_approval' => true,  'description' => 'Accès sur demande et validation'],
            ['code' => 'CONFIDENTIEL','name' => 'Confidentiel',       'color_hex' => '#fd7e14', 'access_level' => 4, 'requires_approval' => true,  'description' => 'Données sensibles, accès très limité'],
            ['code' => 'SECRET',     'name' => 'Secret / Classifié',  'color_hex' => '#dc3545', 'access_level' => 5, 'requires_approval' => true,  'description' => 'Données classifiées, accès exceptionnel'],
        ];

        foreach ($levels as $data) {
            DB::table('sensitivity_levels')->updateOrInsert(
                ['code' => $data['code']],
                array_merge($data, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $this->command->info('Niveaux de sensibilité créés.');
    }
}

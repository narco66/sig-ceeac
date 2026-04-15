<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThematicDomainsSeeder extends Seeder
{
    public function run(): void
    {
        $domains = [
            ['code' => 'ENV',  'name' => 'Environnement',          'name_en' => 'Environment',      'color_hex' => '#2d6a4f', 'icon' => 'bi-tree-fill',              'sort_order' => 1],
            ['code' => 'FOR',  'name' => 'Forêts',                  'name_en' => 'Forests',           'color_hex' => '#1b4332', 'icon' => 'bi-tree',                   'sort_order' => 2],
            ['code' => 'EAU',  'name' => 'Ressources en eau',       'name_en' => 'Water Resources',   'color_hex' => '#0077b6', 'icon' => 'bi-droplet-fill',           'sort_order' => 3],
            ['code' => 'AGR',  'name' => 'Agriculture',             'name_en' => 'Agriculture',       'color_hex' => '#a7c957', 'icon' => 'bi-flower1',                'sort_order' => 4],
            ['code' => 'MIN',  'name' => 'Mines et ressources',     'name_en' => 'Mining',            'color_hex' => '#6b4226', 'icon' => 'bi-gem',                    'sort_order' => 5],
            ['code' => 'INF',  'name' => 'Infrastructures',         'name_en' => 'Infrastructure',    'color_hex' => '#495057', 'icon' => 'bi-buildings-fill',         'sort_order' => 6],
            ['code' => 'TRN',  'name' => 'Transport',               'name_en' => 'Transport',         'color_hex' => '#e63946', 'icon' => 'bi-truck-flatbed',          'sort_order' => 7],
            ['code' => 'ENE',  'name' => 'Énergie',                 'name_en' => 'Energy',            'color_hex' => '#f4a261', 'icon' => 'bi-lightning-fill',         'sort_order' => 8],
            ['code' => 'DEM',  'name' => 'Démographie',             'name_en' => 'Demographics',      'color_hex' => '#457b9d', 'icon' => 'bi-people-fill',            'sort_order' => 9],
            ['code' => 'SAN',  'name' => 'Santé',                   'name_en' => 'Health',            'color_hex' => '#e63946', 'icon' => 'bi-heart-pulse-fill',       'sort_order' => 10],
            ['code' => 'EDU',  'name' => 'Éducation',               'name_en' => 'Education',         'color_hex' => '#2a9d8f', 'icon' => 'bi-book-fill',              'sort_order' => 11],
            ['code' => 'SEC',  'name' => 'Sécurité',                'name_en' => 'Security',          'color_hex' => '#264653', 'icon' => 'bi-shield-fill',            'sort_order' => 12],
            ['code' => 'ECO',  'name' => 'Économie',                'name_en' => 'Economy',           'color_hex' => '#e9c46a', 'icon' => 'bi-currency-exchange',      'sort_order' => 13],
            ['code' => 'ADM',  'name' => 'Administration',          'name_en' => 'Administration',    'color_hex' => '#003d7a', 'icon' => 'bi-building-fill',          'sort_order' => 14],
            ['code' => 'CLI',  'name' => 'Climat',                  'name_en' => 'Climate',           'color_hex' => '#48cae4', 'icon' => 'bi-cloud-sun-fill',         'sort_order' => 15],
            ['code' => 'TOPO', 'name' => 'Topographie',             'name_en' => 'Topography',        'color_hex' => '#8d6e63', 'icon' => 'bi-map-fill',               'sort_order' => 16],
            ['code' => 'OCD',  'name' => 'Océans et côtes',         'name_en' => 'Oceans & Coasts',   'color_hex' => '#023e8a', 'icon' => 'bi-water',                  'sort_order' => 17],
            ['code' => 'BIO',  'name' => 'Biodiversité',            'name_en' => 'Biodiversity',      'color_hex' => '#52b788', 'icon' => 'bi-bug-fill',               'sort_order' => 18],
        ];

        foreach ($domains as $data) {
            DB::table('thematic_domains')->updateOrInsert(
                ['code' => $data['code']],
                array_merge($data, [
                    'parent_id'  => null,
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('Domaines thématiques créés.');
    }
}
